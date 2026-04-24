(function($){
	var initLayout = function() {
		var hash = window.location.hash.replace('#', '');
		var currentTab = $('ul.navigationTabs a')
							.bind('click', showTab);
							//.filter('a[rel=' + hash + ']');
		if (currentTab.size() == 0) {
			currentTab = $('ul.navigationTabs a:first');
		}
		showTab.apply(currentTab.get(0));
		
		
		
		
		
		$('#colorpickerHolder_cabecera').ColorPicker({
			flat: true,
			color: '#f0f0f1',
			onChange: function (hsb, hex, rgb) {
				document.getElementById('nuevo_follow_up_cabecera').style.backgroundColor = "#" + hex;
				colorCabecera = hex;	
			}
		});
		
		
		
		
		$('#colorpickerHolder_boton').ColorPicker({
			flat: true,
			color: '#50e3c2',
			onChange: function (hsb, hex, rgb) {
				document.getElementById('nuevo_follow_up_boton').style.backgroundColor = "#" + hex;	
				colorBoton = hex;
			}
		});
		
		
		$('#colorpickerHolder_texto_boton').ColorPicker({
			flat: true,
			color: '#FFF',
			onChange: function (hsb, hex, rgb) {
				document.getElementById('nuevo_follow_up_boton').style.color = "#" + hex;
				colorTextoBoton = hex;	
			}
		});
		
		
		
		
		$('#colorpickerHolder_redes_sociales').ColorPicker({
			flat: true,
			color: '#222',
			onChange: function (hsb, hex, rgb) {
				document.getElementById('nuevo_follow_up_redes_sociales').style.backgroundColor = "#" + hex;	
				colorFondoRedSocial = hex;	
				
			}
		});
		
		
		$('#colorpickerHolder_footer').ColorPicker({
			flat: true,
			color: '#222',
			onChange: function (hsb, hex, rgb) {
				document.getElementById('nuevo_follow_up_footer_info').style.backgroundColor = "#" + hex;
				colorFondoFooter = hex;
			}
		});
		
		
		
		
		
		
		$('#colorpickerHolder2').ColorPicker({
			flat: true,
			color: '#00ff00',
			onSubmit: function(hsb, hex, rgb) {
				$('#colorSelector2 div').css('backgroundColor', '#' + hex);
			}
		});
		
		$('#colorpickerHolder2>div').css('position', 'absolute');
		
		var widt = false;
		
		$('#colorSelector2').bind('click', function() {
			$('#colorpickerHolder2').stop().animate({height: widt ? 0 : 173}, 500);
			widt = !widt;
		});
		
		$('#colorpickerField1, #colorpickerField2, #colorpickerField3').ColorPicker({
			onSubmit: function(hsb, hex, rgb, el) {
				$(el).val(hex);
				$(el).ColorPickerHide();
			},
			onBeforeShow: function () {
				$(this).ColorPickerSetColor(this.value);
			}
		})
		.bind('keyup', function(){
			$(this).ColorPickerSetColor(this.value);
		});
		
		$('#colorSelector').ColorPicker({
			color: '#0000ff',
			onShow: function (colpkr) {
				$(colpkr).fadeIn(500);
				return false;
			},
			onHide: function (colpkr) {
				$(colpkr).fadeOut(500);
				return false;
			},
			onChange: function (hsb, hex, rgb) {
				$('#colorSelector div').css('backgroundColor', '#' + hex);
			}
		});
	};
	
	var showTab = function(e) {
		var tabIndex = $('ul.navigationTabs a')
							.removeClass('active')
							.index(this);
		$(this)
			.addClass('active')
			.blur();
		$('div.tab')
			.hide()
				.eq(tabIndex)
				.show();
	};
	
	EYE.register(initLayout, 'init');
})(jQuery)