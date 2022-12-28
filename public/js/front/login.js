let form = document.querySelector('#form_login'),
    submitButton = document.querySelector('.button_login'),
    noticeEl = document.querySelector('.notice_el');

submitButton.addEventListener('click', () => {
    if (form.email.value && form.password.value) {
        hidInTok(form);
        form.submit();
    } else {
        noticeEl.classList.remove('not_active_notice');
    }
});

form.email.addEventListener('focus', () => {
    noticeEl.classList.add('not_active_notice');
});

form.password.addEventListener('focus', () => {
    noticeEl.classList.add('not_active_notice');
});