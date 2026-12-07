import { useEffect, useState } from 'react'

// Same rule as the task windows of the Kanban board: at most 90% of the app area, centred on it, because inside
// wp-admin the WordPress admin bar and menu take part of the screen.
function appAreaStyle() {
  const root = document.getElementById('fotonic-app-root')?.getBoundingClientRect()
  const top = Math.max(0, document.getElementById('wpadminbar')?.getBoundingClientRect().bottom ?? 0)
  const left = Math.max(0, root?.left ?? 0)
  const width = (root ? Math.min(root.right, document.documentElement.clientWidth) : document.documentElement.clientWidth) - left
  const height = window.innerHeight - top
  return { left: left + width / 2, top: top + height / 2, width: width * 0.9, height: height * 0.9 }
}

export default function useAppAreaStyle() {
  const [style, setStyle] = useState(appAreaStyle)
  useEffect(() => {
    const update = () => setStyle(appAreaStyle())
    window.addEventListener('resize', update)
    return () => window.removeEventListener('resize', update)
  }, [])
  return style
}
