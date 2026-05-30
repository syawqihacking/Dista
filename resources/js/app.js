document.addEventListener('DOMContentLoaded', () => {
	if (typeof lucide !== 'undefined') {
		lucide.createIcons();
	}

	const countdownNodes = document.querySelectorAll('[data-countdown]');
	if (countdownNodes.length > 0) {
		countdownNodes.forEach((node) => {
			const endAt = new Date(node.getAttribute('data-countdown') || '');
			if (Number.isNaN(endAt.getTime())) {
				return;
			}

			const label = node.querySelector('strong');

			const tick = () => {
				const diff = endAt.getTime() - Date.now();
				if (diff <= 0) {
					if (label) {
						label.textContent = '00:00:00';
					}
					return;
				}

				const totalSeconds = Math.floor(diff / 1000);
				const hours = String(Math.floor(totalSeconds / 3600)).padStart(2, '0');
				const minutes = String(Math.floor((totalSeconds % 3600) / 60)).padStart(2, '0');
				const seconds = String(totalSeconds % 60).padStart(2, '0');

				if (label) {
					label.textContent = `${hours}:${minutes}:${seconds}`;
				}

				requestAnimationFrame(() => setTimeout(tick, 1000));
			};

			tick();
		});
	}

	const fileInputs = document.querySelectorAll('input[type="file"][data-preview-target]');
	fileInputs.forEach((input) => {
		input.addEventListener('change', () => {
			const targetId = input.getAttribute('data-preview-target');
			const target = targetId ? document.getElementById(targetId) : null;
			const file = input.files && input.files[0] ? input.files[0] : null;

			if (!target || !file) {
				if (target) {
					target.style.display = 'none';
				}
				return;
			}

			const img = target.querySelector('img');
			if (!img) {
				return;
			}

			img.src = URL.createObjectURL(file);
			target.style.display = 'block';
		});
	});
});

if (typeof window.toggleDropdown !== 'function') {
	window.toggleDropdown = () => {
		document.getElementById('userDropdown')?.classList.toggle('show');
	};
}

if (typeof window.toggleMobileNav !== 'function') {
	window.toggleMobileNav = () => {
		document.getElementById('navLinks')?.classList.toggle('mobile-open');
	};
}
