/**
 * Great British Polo theme script.
 */
(function () {
	var toggle = document.querySelector('[data-mobile-nav-toggle]');
	var panel = document.querySelector('[data-mobile-nav-panel]');

	if (toggle && panel) {
		toggle.addEventListener('click', function () {
			var open = toggle.getAttribute('aria-expanded') === 'true';
			toggle.setAttribute('aria-expanded', open ? 'false' : 'true');
			panel.hidden = open;
		});
	}

	document.querySelectorAll('[data-nav-dropdown-toggle]').forEach(function (button) {
		button.addEventListener('click', function () {
			var expanded = button.getAttribute('aria-expanded') === 'true';
			var controls = button.getAttribute('aria-controls');
			var submenu = controls ? document.getElementById(controls) : null;

			button.setAttribute('aria-expanded', expanded ? 'false' : 'true');
			var icon = button.querySelector('[aria-hidden="true"]');
			if (icon) {
				icon.textContent = expanded ? '+' : '−';
			}

			if (submenu) {
				submenu.hidden = expanded;
			}
		});
	});
})();
