/*
 Plugin Name: Ultimate Member - Optimize and Color
 Description: Script for the wp-admin > Ultimate Member > Settings > Appearance > Colors screen.
 Version: 1.4.0
 Author: umdevelopera
 Author URI: https://github.com/umdevelopera
*/

(function () {

	// Handle the "Apply" and "Delete" link click.
	let $colorsTable: null|HTMLElement = document.querySelector('.um-colors-table');
	if ( null !== $colorsTable ) {
		$colorsTable.addEventListener( 'click', function( e ): boolean|void {
			const target: HTMLElement  = e.target as HTMLElement;
			const $a: null|HTMLElement = 'A' === target.tagName ? target : target.closest('a');

			if ( null !== $a && $a.matches('a[data-confirm]') ) {
				let message: null|string = target.getAttribute('data-confirm');
				if ( null !== message && confirm( message ) ) {
					if ( null !== $a.parentElement && $a.parentElement.matches('.apply,.delete') ) {
						let tr: null|HTMLElement = $a.closest( 'tr' );
						if ( null !== tr ) {
							tr.style.opacity       = '0.6';
							tr.style.pointerEvents = 'none';
						}
					}
				} else {
					return false;
				}
			}
		});
	}

	// Handle the "Add color scheme" button click.
	if ( 'undefined' !== window['um_color_add'] ) {
		const $btn: HTMLButtonElement  = window['um_color_add'];
		const $block: null|HTMLElement = document.querySelector('.upload-um-color-scheme');
		if ( null !== $block ) {
			$btn.addEventListener( 'click', function(): void {
				$block.style.display = $block.checkVisibility() ? 'none' : 'block';
			});
		}
	}

	// Color scheme import form.
	if ( 'undefined' !== document.forms['um_color_import'] ) {
		const $form: HTMLElement            = document.forms['um_color_import'];
		const $btn: null|HTMLButtonElement  = $form.querySelector('#um_color_import');
		const $input: null|HTMLInputElement = $form.querySelector('#colorsjson');

		$form.addEventListener( 'submit', function(): void {
			if ( null !== $btn ) {
				$btn.setAttribute( 'disabled', 'disabled' );
				$form.style.opacity = '0.6';
			}
		});

		$input && $input.addEventListener( 'change', function (): void {
			if ( null !== $btn ) {
				$btn.disabled = ! $input.value;
			}
		});
	}

})();