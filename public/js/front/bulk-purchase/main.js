let form = document.querySelector('#form_bulk_purchase'),
    submitButton = document.querySelector('.button_submit');

submitButton.addEventListener('click', () => {
    hidInTok(form);
    form.submit();
});