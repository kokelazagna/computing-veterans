export const ajaxPost = async (url, data) => {
	// Use baseUrl if available, otherwise use the url as-is
	const fullUrl = (typeof window !== 'undefined' && window.baseUrl) ? window.baseUrl(url) : url;
	const res = await fetch(fullUrl, {
		method: 'POST',
		headers: {
			'Content-Type': 'application/json',
			'Accept': 'application/json',
			'Cache-Control': 'no-cache'
		},
		body: JSON.stringify(data)
	});

	const contentType = res.headers.get('content-type') || '';
	const rawBody = await res.text();
	const trimmed = (rawBody || '').trim();

	// Handle empty bodies (e.g., 204/304 or whitespace-only) to avoid JSON parse errors
	if (!trimmed) {
		return {
			success: false,
			error: true,
			data: null,
			msg: `Empty response (status ${res.status})`
		};
	}

	// If header says JSON or body looks like JSON, attempt to parse
	if (contentType.includes('application/json') || /^[{\[]/.test(trimmed)) {
		try { return JSON.parse(rawBody); } catch (err) {
			return {
				success: false,
				error: true,
				data: rawBody,
				msg: 'Failed to parse JSON response'
			};
		}
	}

	return {
		success: false,
		error: true,
		data: rawBody || null,
		msg: 'Server returned invalid response format from ajax'
	};
};

export const ajaxGet = async (url, _retried = false) => {
	// Use baseUrl if available, otherwise use the url as-is
	const fullUrl = (typeof window !== 'undefined' && window.baseUrl) ? window.baseUrl(url) : url;
	const res = await fetch(fullUrl, {
		method: 'GET',
		headers: {
			'Content-Type': 'application/json',
			'Accept': 'application/json',
			'Cache-Control': 'no-cache'
		},
		cache: 'no-cache'
	});

	const contentType = res.headers.get('content-type') || '';
	const rawBody = await res.text();
	const trimmed = (rawBody || '').trim();

	// If we got an empty 200/204 body, try one cache-busting retry once
	if (!trimmed && !_retried) {
		const retryUrl = url.includes('?') ? `${url}&__ts=${Date.now()}` : `${url}?__ts=${Date.now()}`;
		return ajaxGet(retryUrl, true);
	}

	// Handle empty bodies (cached 304 or persistent empty) safely
	if (!trimmed) {
		// Treat empty 2xx as a valid empty payload to avoid breaking UI
		if (res.ok) {
			return { success: true, error: false, data: [], msg: 'Empty response (treated as empty list)' };
		}
		return {
			success: false,
			error: true,
			data: null,
			msg: `Empty response (status ${res.status})`
		};
	}

	// If header says JSON or body looks like JSON, attempt to parse
	if (contentType.includes('application/json') || /^[{\[]/.test(trimmed)) {
		try { return JSON.parse(rawBody); } catch (err) {
			return {
				success: false,
				error: true,
				data: rawBody,
				msg: 'Failed to parse JSON response'
			};
		}
	}

	return {
		success: false,
		error: true,
		data: rawBody || null,
		msg: 'Server returned invalid response format'
	};
};

export const getFormData = (form) =>{
    const formData = new FormData(form);
    return Object.fromEntries(formData.entries());
}

export const message = (msg, type = 'info') => {
	const msgBanner = document.createElement('div');
	msgBanner.className = 'msg';
	document.body.appendChild(msgBanner);
	
	let icon = '';
	let cssClass = '';
	
	if (type === 'success') {
		icon = '<i class="fas fa-check-circle"></i>';
		cssClass = 'msg-success';
	} else if (type === 'error') {
		icon = '<i class="fas fa-exclamation-circle"></i>';
		cssClass = 'msg-error';
	} else if (type === 'warning') {
		icon = '<i class="fas fa-exclamation-triangle"></i>';
		cssClass = 'msg-warning';
	} else if (type === 'info') {
		icon = '<i class="fas fa-info-circle"></i>';
		cssClass = 'msg-info';
	} else {
		icon = '<i class="fas fa-exclamation-circle"></i>';
		cssClass = 'msg-warning';
	}
	
	msgBanner.classList.add(cssClass);
	msgBanner.innerHTML = `<p>${icon} ${msg}</p>`;

	setTimeout(() => {
		msgBanner.classList.add('show');
	}, 10);
	setTimeout(() => {
		msgBanner.classList.remove('show');
	}, 3000);
}

export const showButtonSpinner = (button, text = "Loading...") => {
	button.disabled = true;
	button.classList.add('disabled');
    button.innerHTML = `
        <i class="fa-solid fa-spinner fa-spin"></i> ${text}
    `;

};

export const hideButtonSpinner = (button, originalText) => {
	button.disabled = false;
	button.classList.remove('disabled');
    button.innerHTML = originalText;
};


export const spinner = (text) =>{ 
	const spinner = document.createElement('div'); 
	spinner.className = 'spinner'; 
	spinner.innerHTML = `<p><i data-lucide="loader"></i> ${text}</p>`; 
	document.body.appendChild(spinner); 
}

// Page Loader - shows loading overlay for entire page
let pageLoader = null;

export const showPageLoader = (text = "Loading...") => {
	// Remove existing loader if any
	if (pageLoader) {
		hidePageLoader();
	}
	
	pageLoader = document.createElement('div');
	pageLoader.className = 'page-loader';
	pageLoader.innerHTML = `
		<div class="page-loader-content">
			<div class="page-loader-spinner">
				<i class="fas fa-spinner fa-spin"></i>
			</div>
			<p class="page-loader-text">${text}</p>
		</div>
	`;
	document.body.appendChild(pageLoader);
	
	// Add class to body to prevent scrolling
	document.body.classList.add('page-loading');
	
	// Trigger animation
	setTimeout(() => {
		if (pageLoader) {
			pageLoader.classList.add('active');
		}
	}, 10);
};

export const hidePageLoader = () => {
	if (pageLoader) {
		pageLoader.classList.remove('active');
		setTimeout(() => {
			if (pageLoader && pageLoader.parentNode) {
				pageLoader.parentNode.removeChild(pageLoader);
			}
			pageLoader = null;
			document.body.classList.remove('page-loading');
		}, 300); // Match CSS transition time
	}
};

// Auto-hide page loader when page is fully loaded (optional)
export const initAutoPageLoader = () => {
	if (document.readyState === 'loading') {
		showPageLoader('Loading page...');
		window.addEventListener('load', () => {
			hidePageLoader();
		});
	}
};

export const togglePassword = (passwordInput, eyeToggle) => {
	var input = passwordInput;
	var eye = eyeToggle;
	if (input.type === 'password') {
		input.type = 'text';
		eye.className = 'fa-regular fa-eye-slash eye-icon';
	} else {
		input.type = 'password';
		eye.className = 'fa-regular fa-eye eye-icon';
	}
}

export const modalForm = (form)=>{

	let activeModal = false;
	let backdrop = null;

	const open = ()=>{
		if(activeModal) close();

		backdrop = document.createElement('div');
		backdrop.className = 'backdrop-modal';
		document.body.appendChild(backdrop);

		form.style.display = 'block';
		backdrop.classList.add('show');
		activeModal = true;

		document.body.classList.add('modal-open');

		backdrop.addEventListener('click',close);
	}

		const close = ()=>{
			if(!activeModal) return;

			form.style.display = 'none';
			backdrop.classList.remove('show'); 
			document.body.removeChild(backdrop);
			activeModal = false

			document.body.classList.remove('modal-open');

			// const txtArea = form?.querySelectorAll('textarea');
			// const inputs = form?.querySelectorAll('input');
			// const img = form?.querySelectorAll('img');

			// for(const inpt of inputs) inpt.value = "";

			// for(const inpt of txtArea) inpt.value = "";

			// for(const inpt of img) inpt.src = "";	
		}

	return {open,close};	
}



