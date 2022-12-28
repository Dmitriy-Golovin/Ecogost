document.body.addEventListener('click', (e) => {
    if (e.target.classList.contains('filter_clear_button')) {
		let container = e.target.closest('form'),
			fieldList = container.querySelectorAll('input'),
			selectList = container.querySelectorAll('select');

		for (let el of fieldList) {
			if (el.getAttribute('type') === 'button' || el.getAttribute('type') === 'submit') {
				continue;
			}
			
			el.value = '';
		}

		for (let el of selectList) {	
			el.selectedIndex = '';
		}

		container.submit();
	}
});