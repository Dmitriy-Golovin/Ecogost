function upCsr(callback) {
    let xhr = new XMLHttpRequest();

		xhr.onreadystatechange = function() {
			if (xhr.readyState == 4 && xhr.status == 200) {
				let result = JSON.parse(xhr.responseText),
					csrfMeta = document.querySelector('meta[name=X-CSRF-TOKEN]');
				csrfMeta.setAttribute('content', result['token']);
				callback();
			}
		};

		xhr.open('GET', '/cs');
		xhr.setRequestHeader('Content-Type', 'application/json');
		xhr.setRequestHeader("X-Requested-With", "XMLHttpRequest");
		xhr.setRequestHeader("X-DATA-CS", "get");
		xhr.send();
}