/**
 * SolarPro front-end entry.
 * Keep this lean — enhance progressively, no jQuery.
 */

(() => {
	const root = document.documentElement;

	root.classList.add('solarpro-js');

	const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
	if (reduceMotion.matches) {
		root.classList.add('solarpro-reduce-motion');
	}
})();
