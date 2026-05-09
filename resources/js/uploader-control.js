// noinspection SpellCheckingInspection

const inputStepAndLinks = document.querySelectorAll("input[data-control]")
const btnsPlus = document.querySelectorAll("button[data-plus]")
const actionBtn = document.getElementById("action-button")
const requiredFields = document.querySelectorAll("[required]")
const warning = document.getElementById('warning')
const warnStp = document.getElementById('warn-steps')
const formContainer = document.getElementById("modal-form-container")


//^  ***  Some values than app/Http/Requests/IdeaRequest.php *** *!/
const MIN_TEXT = 10
const MAX_TEXT = 255

let warmMems  //^ Mesaje de tamaños*!/

const checkIsValidRequired = (val, theId = false) => {
  const theMax = theId ? true : val <= MAX_TEXT  //^ not chequing MAX_TEXT for description field
  const checker = val >= MIN_TEXT && theMax
  actionBtn.disabled = !checker
  if (val < MIN_TEXT) warmMems = `needs Min: ${MIN_TEXT}`
  if (val > MAX_TEXT) warmMems = `has more than Max: ${MAX_TEXT}`
  warnStp.innerHTML = ` 🔴 &nbsp The text ${warmMems} caracters &nbsp 🔴 `
  return checker
}

const checkStepAndLinks = (val, index) => {
  const check = val === 0 || (val >= MIN_TEXT && val <= MAX_TEXT)
  console.log(btnsPlus[index].id)
  actionBtn.disabled = !check
  if (check) checkRequireds()
  if (btnsPlus[index].id === 'button-link') {
    checkUlr()
    return
  }
  if (btnsPlus[index].id !== 'button-link')
    btnsPlus[index].disabled = !check

  warning.disabled = !check
  warnStp.disabled = !warning.disabled
  return check
}

function checkRequireds() {
  requiredFields.forEach(field => {
    checkIsValidRequired(field.value.length, field.name === 'description')
  })
}


//^ Cheching values when click in any place of form
formContainer.addEventListener("click", (e) => {
  console.log(e.target)
  if (e.target.id === 'action-button')
    return
  for (const field of inputStepAndLinks)
    field.click()
  checkRequireds()

})

//^ Checkin valid length while typing in required fields.
for (const field of requiredFields) {
  field.addEventListener('input', checkRequireds)
}

function checkUlr() {
  const texto = document.getElementById("new-link").value
  const isUrl = /^https?:\/\/([\w-]+\.)+[\w]{2,}(\/\S*)?$/i;

  const noLink = !isUrl.test(texto.trim())
  document.getElementById('button-link').disabled = noLink

  if (noLink) {
    warnStp.innerHTML = " 🔴 &nbsp; &nbsp;  This text is not a valid URL &nbsp; &nbsp; 🔴 "
    warning.disabled = true
  } else {
    warning.disabled = false
  }
  warnStp.disabled = !warning.disabled
}

for (const [idx, field] of inputStepAndLinks.entries()) {
  field.addEventListener('input', () => checkStepAndLinks(field.value.length, idx));

  field.addEventListener('click', () => {
    inputStepAndLinks.forEach((other, index) => {
      if (other !== field && other !== document.activeElement) {
        other.value = ''
        btnsPlus[index].disabled = true
      }
    })
    warnStp.disabled = true
    warning.disabled = true
  })
}
