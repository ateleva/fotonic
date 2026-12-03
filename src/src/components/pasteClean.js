// Clean-up for HTML pasted into the TinyMCE editors (Word, Google Docs, web pages).
//
// What survives: paragraphs, line breaks, bold, italic, underline, strikethrough, links, simple lists
// and (when allowTables is on) tables with their sizes, borders, spacing and alignment, never their
// colours. Everything else goes: inline styles, classes, ids, fonts, span/div wrappers, Office tags,
// comments, images, headings (a heading becomes a bold paragraph). Bold, italic, underline and
// strikethrough that a source expressed through styles (font-weight, font-style, text-decoration)
// are first turned into strong, em, u and s, then the styles are dropped.
//
// cleanPastedNode() works on a detached DOM node; the pure helpers above it only deal with strings.

const ELEMENT = 1
const TEXT = 3
const COMMENT = 8
const SHOW_COMMENT = 128

const FORMAT_TAGS = ['strong', 'em', 'u', 's']
const BLOCK_TAGS = new Set(['p', 'ul', 'ol', 'li', 'table', 'thead', 'tbody', 'tfoot', 'tr', 'td', 'th'])
const TABLE_TAGS = new Set(['table', 'thead', 'tbody', 'tfoot', 'tr', 'td', 'th'])
const COLUMN_TAGS = new Set(['colgroup', 'col'])
// What a pasted table element keeps besides its style (which goes through cleanTableStyle()).
const TABLE_ATTRIBUTES = ['border', 'cellpadding', 'cellspacing', 'width', 'height', 'align', 'valign', 'colspan', 'rowspan', 'span']
const TABLE_STYLES = /^(width|height|vertical-align|text-align|border-collapse|border-spacing|padding(-(top|right|bottom|left))?)$/
const BORDER_STYLES = /^border(-(top|right|bottom|left))?(-(width|style))?$/
const BORDER_TOKEN = /^(0|\d*\.?\d+(px|pt|pc|em|rem|mm|cm|in|%)|thin|medium|thick|none|hidden|dotted|dashed|solid|double|groove|ridge|inset|outset)$/
const TABLE_STYLE_NAMES = ['width', 'height', 'vertical-align', 'text-align', 'border-collapse', 'border-spacing', 'padding', 'border', 'border-width', 'border-style']
  .concat(['top', 'right', 'bottom', 'left'].reduce((all, side) => all.concat(`padding-${side}`, `border-${side}`, `border-${side}-width`, `border-${side}-style`), []))

// How the editor writes underline and strikethrough: as tags. TinyMCE's own default is a styled span,
// listed second so that text saved that way is still recognised and can be switched off.
export const EDITOR_FORMATS = {
  underline: [{ inline: 'u', remove: 'all' }, { inline: 'span', styles: { textDecoration: 'underline' }, exact: true }],
  strikethrough: [{ inline: 's', remove: 'all' }, { inline: 'span', styles: { textDecoration: 'line-through' }, exact: true }, { inline: 'strike', remove: 'all' }],
}
const CONTAINER_TAGS = new Set([
  'div', 'section', 'article', 'header', 'footer', 'main', 'aside', 'nav', 'figure', 'figcaption',
  'blockquote', 'address', 'pre', 'dl', 'dt', 'dd', 'center', 'details', 'summary', 'fieldset',
  'legend', 'form', 'hgroup', 'body', 'html', 'caption',
])
const DROPPED_TAGS = new Set([
  'script', 'style', 'meta', 'link', 'title', 'head', 'base', 'noscript', 'template', 'img',
  'picture', 'source', 'svg', 'canvas', 'iframe', 'object', 'embed', 'applet', 'video', 'audio',
  'map', 'area', 'math', 'input', 'button', 'select', 'option', 'optgroup', 'datalist', 'textarea',
  'hr', 'frame', 'frameset',
])

// "color: red; font-weight:700" -> { color: 'red', 'font-weight': '700' } (names lower-cased).
export function parseStyle(style) {
  const out = {}
  if (typeof style !== 'string') return out
  style.split(';').forEach((declaration) => {
    const at = declaration.indexOf(':')
    if (at < 1) return
    const name = declaration.slice(0, at).trim().toLowerCase()
    const value = declaration.slice(at + 1).replace(/!important/i, '').trim().toLowerCase()
    if (name && value) out[name] = value
  })
  return out
}

// font-weight values that read as bold: the keywords and every numeric weight from 600 up.
export function isBoldWeight(value) {
  if (typeof value !== 'string') return false
  const v = value.trim().toLowerCase()
  if (v === 'bold' || v === 'bolder') return true
  return /^\d+$/.test(v) && Number(v) >= 600
}

export function isItalicStyle(value) {
  return typeof value === 'string' && /^(italic|oblique)\b/.test(value.trim().toLowerCase())
}

export function hasUnderline(value) {
  return typeof value === 'string' && /\bunderline\b/.test(value.toLowerCase())
}

export function hasStrike(value) {
  return typeof value === 'string' && /\bline-through\b/.test(value.toLowerCase())
}

// The style a pasted table element keeps: shape, spacing, alignment and border width and line, no colour.
export function cleanTableStyle(style) {
  const parsed = parseStyle(style)
  return Object.keys(parsed).reduce((out, name) => {
    let value = parsed[name]
    if (/url\(|expression|javascript/.test(value)) return out
    if (BORDER_STYLES.test(name)) {
      value = value.replace(/[a-z-]+\([^)]*\)/g, ' ').split(/\s+/).filter((token) => BORDER_TOKEN.test(token)).join(' ')
    } else if (!TABLE_STYLES.test(name)) {
      return out
    }
    if (value) out.push(`${name}: ${value}`)
    return out
  }, []).join('; ')
}

function clearTableAttributes(el) {
  const style = cleanTableStyle(el.getAttribute('style'))
  clearAttributes(el, TABLE_ATTRIBUTES)
  if (style) el.setAttribute('style', style)
}

// Google Docs sends links through www.google.com/url?q=<real address>: use the real address.
function unwrapRedirect(href) {
  if (!/^https?:\/\/(www\.)?google\.[a-z.]+\/url\?/i.test(href)) return href
  try {
    const target = new URL(href).searchParams.get('q')
    return target && /^https?:\/\//i.test(target) ? target : href
  } catch {
    return href
  }
}

// The address a pasted link keeps, or '' when the link must go (no address, page anchor, script).
export function cleanHref(href) {
  const value = unwrapRedirect(typeof href === 'string' ? href.trim() : '')
  if (!value || value.charAt(0) === '#') return ''
  // Blanks and control characters inside the scheme (java<tab>script:) do not stop a browser.
  const scheme = value.split('').filter((c) => c.charCodeAt(0) > 32).join('')
  if (/^(javascript|vbscript|data|file|blob):/i.test(scheme)) return ''
  return value
}

function tagOf(node) {
  return node.nodeName.toLowerCase()
}

function unwrap(el) {
  const parent = el.parentNode
  if (!parent) return
  while (el.firstChild) parent.insertBefore(el.firstChild, el)
  parent.removeChild(el)
}

function clearAttributes(el, keep) {
  Array.from(el.attributes).forEach((attr) => {
    if (!keep || keep.indexOf(attr.name.toLowerCase()) === -1) el.removeAttribute(attr.name)
  })
}

function isBlock(node) {
  return node.nodeType === ELEMENT && BLOCK_TAGS.has(tagOf(node))
}

function hasBlockChild(el) {
  return Array.from(el.childNodes).some(isBlock)
}

function insideLink(el) {
  for (let p = el.parentNode; p && p.nodeType === ELEMENT; p = p.parentNode) {
    if (tagOf(p) === 'a') return true
  }
  return false
}

// Which of strong / em / u / s an element stands for, from its own tag and its style attribute.
function formatsOf(el, tag, link) {
  const style = parseStyle(el.getAttribute('style'))
  const weight = style['font-weight']
  const fontStyle = style['font-style']
  const decoration = style['text-decoration-line'] || style['text-decoration']
  return {
    strong: tag === 'b' || tag === 'strong' ? weight === undefined || isBoldWeight(weight) : isBoldWeight(weight),
    em: tag === 'i' || tag === 'em' ? fontStyle === undefined || isItalicStyle(fontStyle) : isItalicStyle(fontStyle),
    u: !link && (tag === 'u' || hasUnderline(decoration)),
    s: tag === 's' || tag === 'strike' || tag === 'del' || hasStrike(decoration),
  }
}

// Nest the wanted formats (outermost first) around the given nodes; returns the outermost node.
function wrapNodes(doc, nodes, formats) {
  const tags = FORMAT_TAGS.filter((name) => formats[name])
  if (!tags.length) return null
  const outer = doc.createElement(tags[0])
  let inner = outer
  tags.slice(1).forEach((name) => {
    const next = doc.createElement(name)
    inner.appendChild(next)
    inner = next
  })
  nodes.forEach((node) => inner.appendChild(node))
  return outer
}

function wrapChildren(el, formats) {
  if (!el.firstChild || hasBlockChild(el)) return
  const outer = wrapNodes(el.ownerDocument, Array.from(el.childNodes), formats)
  if (outer) el.appendChild(outer)
}

function rename(el, name) {
  const next = el.ownerDocument.createElement(name)
  while (el.firstChild) next.appendChild(el.firstChild)
  el.parentNode.replaceChild(next, el)
  return next
}

function cleanBlock(el, tag, allowTables) {
  const formats = formatsOf(el, tag, false)
  if (/^h[1-6]$/.test(tag)) {
    const p = rename(el, 'p')
    wrapChildren(p, { ...formats, strong: true })
    return
  }
  if (tag === 'p' || tag === 'li') {
    clearAttributes(el)
    wrapChildren(el, formats)
    return
  }
  if (tag === 'ul' || tag === 'ol') {
    clearAttributes(el)
    return
  }
  if (TABLE_TAGS.has(tag)) {
    if (allowTables) {
      clearTableAttributes(el)
      return
    }
    // Without tables a cell becomes a paragraph and the rest of the table frame disappears.
    if ((tag === 'td' || tag === 'th') && !hasBlockChild(el)) {
      const p = rename(el, 'p')
      wrapChildren(p, formats)
    } else {
      unwrap(el)
    }
    return
  }
  // div and the other generic containers: a container that holds blocks only passes them on,
  // one that holds text becomes a paragraph.
  if (hasBlockChild(el)) {
    unwrap(el)
    return
  }
  const p = rename(el, 'p')
  wrapChildren(p, formats)
}

function cleanLink(el) {
  const href = cleanHref(el.getAttribute('href'))
  if (!href) {
    unwrap(el)
    return
  }
  const target = el.getAttribute('target')
  const rel = el.getAttribute('rel')
  clearAttributes(el)
  el.setAttribute('href', href)
  if (target) el.setAttribute('target', target)
  if (rel) el.setAttribute('rel', rel)
}

function cleanInline(el, tag) {
  const formats = formatsOf(el, tag, insideLink(el))
  const outer = wrapNodes(el.ownerDocument, Array.from(el.childNodes), formats)
  if (outer) el.parentNode.replaceChild(outer, el)
  else unwrap(el)
}

function cleanElement(el, allowTables) {
  const tag = tagOf(el)
  if (DROPPED_TAGS.has(tag)) {
    el.parentNode.removeChild(el)
  } else if (COLUMN_TAGS.has(tag)) {
    if (allowTables) clearTableAttributes(el)
    else el.parentNode.removeChild(el)
  } else if (tag === 'br') {
    clearAttributes(el)
  } else if (tag === 'a') {
    cleanLink(el)
  } else if (tag === 'p' || tag === 'ul' || tag === 'ol' || tag === 'li' || /^h[1-6]$/.test(tag) || TABLE_TAGS.has(tag) || CONTAINER_TAGS.has(tag)) {
    cleanBlock(el, tag, allowTables)
  } else {
    // span, font, b, i, u, o:p and every other inline element.
    cleanInline(el, tag)
  }
}

function collapseWhitespace(root) {
  const stack = [root]
  while (stack.length) {
    const node = stack.pop()
    Array.from(node.childNodes).forEach((child) => {
      if (child.nodeType === TEXT) child.nodeValue = child.nodeValue.replace(/[ \t\r\n\f]+/g, ' ')
      else if (child.nodeType === ELEMENT) stack.push(child)
    })
  }
}

// A list item holds its text directly: <li><p>one</p><p>two</p></li> -> <li>one<br>two</li>.
function flattenListItems(root) {
  Array.from(root.getElementsByTagName('li')).forEach((li) => {
    Array.from(li.childNodes).forEach((child) => {
      if (child.nodeType !== ELEMENT || tagOf(child) !== 'p') return
      if (child.nextSibling) child.parentNode.insertBefore(li.ownerDocument.createElement('br'), child.nextSibling)
      unwrap(child)
    })
  })
}

// <strong><strong>x</strong></strong> -> <strong>x</strong>, <strong>a</strong><strong>b</strong> -> <strong>ab</strong>.
function tidyFormats(root) {
  Array.from(root.querySelectorAll(FORMAT_TAGS.join(','))).reverse().forEach((el) => {
    if (!el.parentNode) return
    const name = tagOf(el)
    for (let p = el.parentNode; p && p !== root; p = p.parentNode) {
      if (p.nodeType === ELEMENT && tagOf(p) === name) {
        unwrap(el)
        return
      }
    }
    const next = el.nextSibling
    if (next && next.nodeType === ELEMENT && tagOf(next) === name) {
      while (next.firstChild) el.appendChild(next.firstChild)
      next.parentNode.removeChild(next)
    }
  })
}

// Empty paragraphs, lists, links and format tags go; a format tag that holds only spaces keeps them.
function pruneEmpty(root) {
  Array.from(root.querySelectorAll('*')).reverse().forEach((el) => {
    if (!el.parentNode) return
    const tag = tagOf(el)
    const hasText = /\S/.test(el.textContent || '')
    if (tag === 'p' || tag === 'ul' || tag === 'ol' || tag === 'li') {
      if (!hasText) el.parentNode.removeChild(el)
    } else if (tag === 'table') {
      if (!hasText) el.parentNode.removeChild(el)
    } else if (tag === 'tr' || tag === 'thead' || tag === 'tbody' || tag === 'tfoot') {
      if (!el.firstElementChild) el.parentNode.removeChild(el)
    } else if (FORMAT_TAGS.indexOf(tag) !== -1 || tag === 'a') {
      if (!el.firstChild) el.parentNode.removeChild(el)
      else if (!hasText) unwrap(el)
    }
  })
}

// The nearest sibling that is not blank text, going forward or backward.
function neighbour(node, forward) {
  let n = forward ? node.nextSibling : node.previousSibling
  while (n && n.nodeType === TEXT && !/\S/.test(n.nodeValue)) n = forward ? n.nextSibling : n.previousSibling
  return n
}

// One line break at most in a row, none at the start or end of a block.
function tidyBreaks(root) {
  Array.from(root.getElementsByTagName('br')).forEach((br) => {
    if (!br.parentNode) return
    const gone = [neighbour(br, false), neighbour(br, true)].some((n) => !n || (n.nodeType === ELEMENT && (isBlock(n) || tagOf(n) === 'br')))
    if (gone) br.parentNode.removeChild(br)
  })
}

// Text that sits next to blocks at the top level gets its own paragraph. Pure inline content
// (a few words pasted in a sentence) is left as it is.
function wrapLooseRuns(root) {
  if (!Array.from(root.childNodes).some(isBlock)) return
  let run = null
  Array.from(root.childNodes).forEach((child) => {
    if (isBlock(child)) {
      run = null
      return
    }
    if (!run) {
      if (child.nodeType === TEXT && !/\S/.test(child.nodeValue)) {
        root.removeChild(child)
        return
      }
      run = root.ownerDocument.createElement('p')
      root.insertBefore(run, child)
    }
    run.appendChild(child)
  })
}

// Leading and trailing blanks of a block go; a bare pasted fragment keeps its own.
function trimEdges(root) {
  const trim = (el, first) => {
    let node = first ? el.firstChild : el.lastChild
    while (node) {
      if (node.nodeType === TEXT) {
        node.nodeValue = first ? node.nodeValue.replace(/^\s+/, '') : node.nodeValue.replace(/\s+$/, '')
        if (node.nodeValue) return
        const sibling = first ? node.nextSibling : node.previousSibling
        node.parentNode.removeChild(node)
        node = sibling
      } else if (node.nodeType === ELEMENT && FORMAT_TAGS.concat('a').indexOf(tagOf(node)) !== -1) {
        trim(node, first)
        return
      } else {
        return
      }
    }
  }
  Array.from(root.querySelectorAll('p,li,td,th')).forEach((el) => {
    trim(el, true)
    trim(el, false)
  })
}

// Clean the HTML held by `root` in place. Options: allowTables keeps simple tables (attributes
// removed); without it tables are flattened into paragraphs.
export function cleanPastedNode(root, options) {
  const allowTables = Boolean(options && options.allowTables)
  const doc = root.ownerDocument
  if (!doc) return root

  const walker = doc.createTreeWalker(root, SHOW_COMMENT)
  const comments = []
  while (walker.nextNode()) comments.push(walker.currentNode)
  comments.forEach((node) => node.nodeType === COMMENT && node.parentNode && node.parentNode.removeChild(node))

  // Deepest first: a node is cleaned after everything inside it.
  Array.from(root.querySelectorAll('*')).reverse().forEach((el) => {
    if (el.parentNode) cleanElement(el, allowTables)
  })

  collapseWhitespace(root)
  flattenListItems(root)
  tidyFormats(root)
  pruneEmpty(root)
  tidyBreaks(root)
  wrapLooseRuns(root)
  trimEdges(root)
  pruneEmpty(root)
  return root
}

// TinyMCE 4.9 init settings for the paste plugin. The plugin removes WebKit inline styles and, for
// Word / Google Docs content, runs its own filter; paste_postprocess then finishes the job.
// Only the styles that carry text formats (and, with tables, their shape) are allowed to reach it.
export function pasteSettings(options) {
  const allowTables = Boolean(options && options.allowTables)
  const tableAttributes = `[style|${TABLE_ATTRIBUTES.join('|')}]`
  const tableElements = ['table', 'thead', 'tbody', 'tfoot', 'tr', 'td', 'th', 'colgroup', 'col']
    .map((name) => `,${name}${allowTables ? tableAttributes : ''}`).join('')
  const textStyles = ['font-weight', 'font-style', 'text-decoration', 'text-decoration-line']
  const tableStyles = allowTables ? TABLE_STYLE_NAMES : []
  return {
    paste_data_images: false,
    paste_merge_formats: true,
    paste_remove_styles_if_webkit: true,
    paste_webkit_styles: textStyles.concat(tableStyles).join(' '),
    paste_retain_style_properties: ['text-decoration', 'text-decoration-line'].concat(tableStyles).join(' '),
    paste_word_valid_elements: '-strong/b,-em/i,-u,-s/strike,-span,-p,-ol,-ul,-li,-h1,-h2,-h3,-h4,-h5,-h6,-p/div,-a[href],br' + tableElements,
    paste_postprocess(_plugin, args) {
      // Text copied inside a TinyMCE editor is already what the editor produced: leave it.
      if (args.internal) return
      cleanPastedNode(args.node, { allowTables })
    },
  }
}

// Clipboard HTML cleaned for an editor that is not TinyMCE (a plain editable box).
export function cleanClipboardHtml(html, options) {
  const doc = new DOMParser().parseFromString(String(html || ''), 'text/html')
  cleanPastedNode(doc.body, options)
  return doc.body.innerHTML
}
