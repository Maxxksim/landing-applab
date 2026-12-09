//
import.meta.glob(['../images/**'])

import Alpine from 'alpinejs'

window.Alpine = Alpine

Alpine.magic('scrollTo', () => (target) => {
  const id = target.replace(/^#/, '')

  if (!id) {
    window.scrollTo({ top: 0, behavior: 'smooth' })
    return
  }
  const element = document.getElementById(id)

  if (element) {
    element.scrollIntoView({ behavior: 'smooth' })
  }
})

Alpine.start()