/**
 * Great British Polo theme script.
 */
(function () {
	var toggle = document.querySelector('[data-mobile-nav-toggle]');
	var panel = document.querySelector('[data-mobile-nav-panel]');

	if (toggle && panel) {
		var closeButtons = document.querySelectorAll('[data-mobile-nav-close]');

		function setMobileNavOpen(open) {
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			panel.setAttribute('aria-hidden', open ? 'false' : 'true');
			panel.classList.toggle('is-open', open);
			document.documentElement.classList.toggle('overflow-hidden', open);
			document.body.classList.toggle('overflow-hidden', open);
		}

		toggle.addEventListener('click', function () {
			var open = toggle.getAttribute('aria-expanded') === 'true';
			setMobileNavOpen(!open);
		});

		closeButtons.forEach(function (button) {
			button.addEventListener('click', function () {
				setMobileNavOpen(false);
			});
		});

		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
				setMobileNavOpen(false);
			}
		});
	}

	document.querySelectorAll('[data-nav-dropdown-toggle]').forEach(function (button) {
		button.addEventListener('click', function () {
			var expanded = button.getAttribute('aria-expanded') === 'true';
			var controls = button.getAttribute('aria-controls');
			var submenu = controls ? document.getElementById(controls) : null;

			button.setAttribute('aria-expanded', expanded ? 'false' : 'true');

			if (submenu) {
				submenu.hidden = expanded;
			}
		});
	});
})();
