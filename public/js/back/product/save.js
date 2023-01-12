document.body.addEventListener('click', function(e) {
	if (e.target.classList.contains('base_submit_button')) {
		let form = e.target.closest('form');
		hidInTok(form);
		form.submit();
	}
});