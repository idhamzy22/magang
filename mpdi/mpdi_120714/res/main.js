//Req: CSJSRequestObject.js
function CreateCookies()
{
    var dev_ip = '';
	  var dev_hport = 80;
	  var dev_mbport = 502;
	  var dev_name = '';
	  
		if (Request.QueryString('dip').Count > 0){
			dev_ip = Request.QueryString('dip').Item(1);
			if (dev_ip.length == 0)
				dev_ip = '192.168.1.1';
		}
		else
			dev_ip = '192.168.1.1';

		if (Request.QueryString('dhport').Count > 0){
			dev_hport = parseInt(Request.QueryString('dhport').Item(1));
			if (dev_hport.length == 0)
				dev_hport = 80;
		}
		else
			dev_mbport = 80;

		if (Request.QueryString('dmbport').Count > 0){
			dev_mbport = parseInt(Request.QueryString('dmbport').Item(1));
			if (dev_mbport.length == 0)
				dev_mbport = 502;
		}
		else
			dev_mbport = 502;

		if (Request.QueryString('dname').Count > 0){
			dev_name = Request.QueryString('dname').Item(1);
			if (dev_name.length == 0)
				dev_name = 'Device';
		}
		else
			dev_name = 'Device';
			
		document.cookie = 'dev_ip=' + escape(dev_ip);
		document.cookie = 'dev_hport=' + dev_hport;
		document.cookie = 'dev_mbport=' + dev_mbport;
		document.cookie = 'dev_name=' + escape(dev_name);
		document.cookie = 'start_url=' + escape(document.location.href);
}

function GetCookie(name) {
  if (document.cookie!="") {
    var toCookie=document.cookie.split("; ");
    for (i=0; i<toCookie.length; i++) {
      var CookieName=toCookie[i].split("=")[0];
      var CookieValue=toCookie[i].split("=")[1];
      if (CookieName==name) return unescape(CookieValue)
    }
  }
} 

//Req: CSJSRequestObject.js
function GetLangFromURL()
{
    var lang = '';
		if (Request.QueryString('l').Count > 0){
			lang = Request.QueryString('l').Item(1);
			if (lang.length == 0)
				lang = 'en';
		}
		else
			lang = 'en';

		if ((lang != 'pl')&&(lang != 'en'))
			lang = 'en';
			
		return lang;
}

function ChangeLang(lang, lang_dir)
{
	  //var dev_ip = GetCookie('dev_ip');
	  //var dev_name = GetCookie('dev_ip');

		//void(open(lang_dir+lang+'/'+GetFilename()+'?dip='+dev_ip+'&dname='+dev_name,'_self','resizable,location,menubar,toolbar,scrollbars,status'));
		void(open(lang_dir+lang+'/'+GetFilename(),'_self','resizable,location,menubar,toolbar,scrollbars,status'));
}

function GetFilename()
{
	var re = /[\w_.-]*?(?=[\?\#])|[\w_.-]*$/;
	return re.exec(document.location.href);
	//[\w_.-]*?(?=[\?\#])|[\w_.-]*$
}

