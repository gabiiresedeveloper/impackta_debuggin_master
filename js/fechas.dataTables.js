(function () {
	
	var customDateDDMMMYYYYToOrd = function (date) {
		"use strict"; //let's avoid tom-foolery in this function
		// Convert to a number YYYYMMDD which we can use to order
		var dateParts = date.split(/-/);
		return (dateParts[2] * 10000) + ($.inArray(dateParts[1].toUpperCase(), ["01", "02", "03", "04", "05", "06", "07", "08", "09", "10", "11", "12"]) * 100) + (dateParts[0]*1);
	};
	 
	// This will help DataTables magic detect the "dd-MMM-yyyy" format; Unshift
	// so that it's the first data type (so it takes priority over existing)
	jQuery.fn.dataTableExt.aTypes.unshift(
		function (sData) {
			"use strict"; //let's avoid tom-foolery in this function
			if (/^([0-2]?\d|3[0-1])-(jan|feb|mar|apr|may|jun|jul|aug|sep|oct|nov|dec)-\d{4}/i.test(sData)) {
				return 'dd-mm-yyyy';
			}
			return null;
		}
	);
	 
	// define the sorts
	jQuery.fn.dataTableExt.oSort['dd-mm-yyyy-asc'] = function (a, b) {
		"use strict"; //let's avoid tom-foolery in this function
		var ordA = customDateDDMMMYYYYToOrd(a),
			ordB = customDateDDMMMYYYYToOrd(b);
		return (ordA < ordB) ? -1 : ((ordA > ordB) ? 1 : 0);
	};
	 
	jQuery.fn.dataTableExt.oSort['dd-mm-yyyy-desc'] = function (a, b) {
		"use strict"; //let's avoid tom-foolery in this function
		var ordA = customDateDDMMMYYYYToOrd(a),
			ordB = customDateDDMMMYYYYToOrd(b);
		return (ordA < ordB) ? 1 : ((ordA > ordB) ? -1 : 0);
	};
 
})();