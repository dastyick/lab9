import { defineStore } from 'pinia'
import { reactive } from 'vue'

export const useFormStore = defineStore('form', () => {
  const contactForm = reactive({
    fullname: '',
    gender: '',
    age: '',
    birth: '',
    phone: '',
    email: '',
    message: ''
  })

  const contactErrors = reactive({
    fullname: '',
    gender: '',
    age: '',
    birth: '',
    phone: '',
    email: '',
    message: ''
  })

  function setContactForm(data) {
    Object.keys(data).forEach(key => {
      if (key in contactForm) {
        contactForm[key] = data[key]
      }
    })
  }

  function setContactField(field, value) {
    if (field in contactForm) {
      contactForm[field] = value
    }
  }

  function setContactError(field, error) {
    if (field in contactErrors) {
      contactErrors[field] = error
    }
  }

  function clearContactForm() {
    Object.keys(contactForm).forEach(key => {
      contactForm[key] = ''
    })
    Object.keys(contactErrors).forEach(key => {
      contactErrors[key] = ''
    })
  }

  function getContactForm() {
    return { ...contactForm }
  }

  function getContactErrors() {
    return { ...contactErrors }
  }

  return {
    contactForm,
    contactErrors,
    setContactForm,
    setContactField,
    setContactError,
    clearContactForm,
    getContactForm,
    getContactErrors
  }
})
