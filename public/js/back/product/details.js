let form = document.querySelector('.upload_product_secondary_file');
	
if (form) {
	let input = form.querySelector('input[type="file"]'),
		label = form.querySelector('label');

	input.addEventListener('change', function() {
		hidInTok(form);
		form.submit();
	});
}

document.body.addEventListener('click', function(e) {
	if (e.target.classList.contains('delete_entity_button')) {
		let noticeModal = document.querySelector('.admin_delete_product'),
			noticeModalBox = noticeModal.querySelector('.modal_box'),
			rejectButton = noticeModal.querySelector('.notice_button_reject');

		noticeModal.classList.add('modal_active');
		noticeModalBox.classList.add('modal_box_active');

		rejectButton.addEventListener('click', function() {
			noticeModalBox.classList.remove('modal_box_active');
			
			setTimeout(function() {
				noticeModal.classList.remove('modal_active');
			}, 300);
		});
	}

	if (e.target.classList.contains('image_template_delete_file_container')
		|| e.target.closest('.image_template_delete_file_container')) {

		let formSecondaryFile = document.querySelector('.upload_product_secondary_file'),
			imageContainer = e.target.closest('.main_file_image_container'),
			productId = imageContainer.dataset.entity_id,
			fileId = imageContainer.dataset.file_id;

		upCsr(function() {
			let csrfVal = document.querySelector('meta[name=X-CSRF-TOKEN]'),
				data = 'csrf_t=' + csrfVal.getAttribute('content') +
					'&product_id=' + productId +
					'&file_id=' + fileId;

				fetch('/admin/products/delete-secondary-file', {
					method: 'POST',
					body: data,
					headers: {
						'Content-Type': 'application/x-www-form-urlencoded',
						'X-Requested-With': 'XMLHttpRequest',
					}
				})
				.then(response => response.json())
				.then(response => {
					csrfVal.setAttribute('content', response.csrf);
					return response;
				})
				.then(response => {
					if (response.res) {
						imageContainer.remove();
						formSecondaryFile.classList.remove('not_active');
					}

					if (!response.res) {
						console.log(response.errors);
					}
				})
				.catch((error) => {
					console.log(error);
				});
		});
	}
});