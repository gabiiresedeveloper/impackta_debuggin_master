jQuery.fn.extend({
  IconSelectBox: function (img) {
    console.log(img);
    var defaultSelect = '#' + this.prop('id');
    var optionArray = [];
    // convert id to class if id given as selector
    var prefix_class = defaultSelect.replace('#', '.');

    var createElements = function () {
      var btn_select = extractText(defaultSelect);

      var button = document.createElement('button');
      button.classList = btn_select + '-select-box';

      var div = document.createElement('div');
      div.classList = btn_select + '-b';

      var ul = document.createElement('ul');
      ul.classList = btn_select + '-a';

      $(div).append(ul);

      $(button).insertAfter(defaultSelect);

      $(div).insertAfter(button);
    };

    var getStorage = function () {
      //var lastSelected = localStorage.getItem(extractText(prefix_class) + '-curr');
      var lastSelected = false;
      if (lastSelected) {
        //find an item with value of lastSelected

        $(prefix_class + '-select-box').html(lastSelected + ' <i data-arrow="true" class="fa fa-angle-down"></i>');
        var val = $(prefix_class + '-select-box').find('[data-value]').data('value');

        $(defaultSelect).val(val);
      } else {
        $(prefix_class + '-select-box').html(optionArray[0] + ' <i data-arrow="true" class="fa fa-angle-down"></i>');
        var val = $(optionArray[0]).find('[data-value]').data('value');

        $(defaultSelect).val(val);
      }
    };

    var extractText = function () {
      return defaultSelect.indexOf('#') > -1 ? defaultSelect.replace('#', '') : defaultSelect.replace('.', '');
    };

    var addCss = function () {
      const head = document.querySelector('head');
      const css = prefix_class + '-a {' +
        'padding-left: 0px;' +
        'background: #636365;' +
        'margin-bottom: 0px;' +
        'margin-top: 10px;' +
        '}' +

        prefix_class + '-a img, ' + prefix_class + '-select-box img{' +
        'max-height: 25px;' +
        'margin-top: 5px;' +
        '}' +

        prefix_class + '-a li{' +
        'list-style: none;' +
        'padding: 5px;' +
        'text-align: left !important;' +
        '}' +

        prefix_class + '-a li{' +
        'border-bottom: 1px solid #dcd6d6;' +
        '}' +

        prefix_class + '-a li:nth-child(1){' +
        'border-topp: 1px solid #dcd6d6;' +
        'margin-top: -10px;' +
        '}' +

        prefix_class + '-a li:hover{' +
        'background-color: #1E90FF;' +
        '}' +

        prefix_class + '-a li img {' +
        'width: 25px;' +
        'height: auto;' +
        'max-height: none;' +
        '}' +

        prefix_class + '-a li span, ' + prefix_class + '-select-box li span {' +
        'margin-left: 10px;' +
        'vertical-align: 13px;' +
        '}' +

        prefix_class + '-b {' +
        'position: absolute;' +
        'display: none;' +
        'width: 253px;' +
        'border: 1px solid;' +
        'margin-left: 0px;' +
        'z-index: 1;' +
        'margin-top: -1px;' +
        '}' +

        prefix_class + '-select-box {' +
        'display: flex;' +
        'position: relative;' +
        'width: 100%;' +
        'height: 30px;' +
        'background-color: #636365;' +
        'border: 1px solid #f0f1f1;' +
        'font-family: "cuerpo", "cuerpoIE", Arial, Helvetica, sans-serif;' +
        'color: #f0f1f1;' +
        'background: url(./img/combobox.png) no-repeat 96% center;' +
        '}' +

        prefix_class + '-select-box i {' +
        'font-size: 2rem;' +
        'top: 10%;' +
        'position: relative;' +
        '}' +

        prefix_class + '-select-box li i {' +
        'font-size: 1.5rem;' +
        '}' +

        prefix_class + '-select-box li {' +
        'display: flex;' +
        'list-style: none;' +
        'float: left;' +
        'padding-bottom: 0px;' +
        'width: 95%;' +
        'text-align: left;' +
        '}' +

        prefix_class + '-select-box li {' +
        'font-size: 12px;' +
        '/*line-height: 20px;*/' +
        '/*font-weight: bold;*/' +
        '/*color: #0F1821;*/' +
        'cursor: pointer;' +
        '}' +

        prefix_class + '-select-box:hover li {' +
        'margin-left: 0px;' +
        '}' +

        prefix_class + '-select-box:hoverr {' +
        'background-color: #F4F3F3;' +
        'border: 1px solid transparent;' +
        'box-shadow: inset 0 0px 0px 1px #ccc;' +
        '}' +

        prefix_class + '-select-box:focus {' +
        'outline:none;' +
        '}';


      $(head).append('<style> ' + css + ' </style>');

    };

    $(defaultSelect).hide();

    $(defaultSelect + ' option').each(function () {
      var text = this.innerText;
      var value = this.value;
      var icon = $(this).data("icon");


      var iconEl;
      if (icon == "" || icon == undefined) {
        iconEl = "";
      } else {
        iconEl = img ? '<img src="' + icon
          + '" alt="icon" data-value="' + value + '"/>'
          : '<i class="' + icon
          + '" data-value="' + value + '"></i>';
      }

      var item = '<li id_='+ $(this).val() +'><div class="containerImageFrame" style="float: left; margin-top: -10px;">' + iconEl + ' </div><span class="containerSpanFrame">' + text + '</span></li>';
      optionArray.push(item);
    })

    createElements();
    addCss();

    $(prefix_class + '-a').html(optionArray);
    getStorage();

    //change button stuff on click
    $(prefix_class + '-a li').click(function () {
      var icon = img ? $(this).find('img').attr("src") : $(this).find('i').attr("class");
      var value = img ? $(this).find('img').data('value') : $(this).find('i').data('value');
      var text = this.innerText;

      var iconEl;
      if (icon == "" || icon == undefined) {
        iconEl = "";
      } else {
        iconEl = img ? '<img src="' + icon
          + '" alt="icon" data-value="' + value + '"/>'
          : '<i class="' + icon
          + '" data-value="' + value + '"></i>';
      }

      var item = '<li id_='+ $(this).val() +'><div style="float: left;margin-top: -5px;">' + iconEl + ' </div><span> ' + text + ' </span>' + '</li>';
      $(prefix_class + '-select-box').html(item + '<i data-arrow="true" class="fa fa-angle-down"></i>');
      $(defaultSelect).val(value);
      $(prefix_class + '-b').toggle();
      //localStorage.setItem(extractText(prefix_class) + '-curr', item);
    });

    $(prefix_class + '-select-box').click(function () {
      var cls = $(this).find('[data-arrow]').attr('class');
      if (cls === "fa fa-angle-up") {
        $(this).find('[data-arrow]').attr('class', 'fa fa-angle-down');
      } else {
        $(this).find('[data-arrow]').attr('class', 'fa fa-angle-up');
      }

      $(prefix_class + '-b').toggle();
      $(".containerImageFrame > img").each(function (index, el) {
        var h = $(this).height();
        var maxH = 40;
        var pt = Math.floor(((maxH - h) / 2));
        $(this).css("padding-top", pt + "px");
      });

      $(".nuevo_followup_tienda_ecommerce-a > li > .containerSpanFrame").each(function (index, el) {
        var h = $(this).height();
        var maxH = 40;
        var t = Math.floor(((maxH - h) / 2)) - 5;
        $(this).css("top", t + "px");
        $(this).css("position", "relative");
      });
    });
  }
})