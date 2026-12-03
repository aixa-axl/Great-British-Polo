/**
 * Great British Polo theme script.
 */
(function () {
	var toggle = document.querySelector('[data-mobile-nav-toggle]');
	var panel = document.querySelector('[data-mobile-nav-panel]');

	if (!toggle || !panel) {
		return;
	}

	toggle.addEventListener('click', function () {
		var open = toggle.getAttribute('aria-expanded') === 'true';
		toggle.setAttribute('aria-expanded', open ? 'false' : 'true');
		panel.hidden = open;
	});
})();
