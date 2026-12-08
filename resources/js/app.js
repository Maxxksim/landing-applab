//
import.meta.glob(['../images/**'])

import Alpine from 'alpinejs'

window.Alpine = Alpine

Alpine.magic('scrollTo', () => (id) => {
  const element = document.getElementById(id)

  if (element) {
    element.scrollIntoView({ behavior: 'smooth' })
  }
})

Alpine.start()