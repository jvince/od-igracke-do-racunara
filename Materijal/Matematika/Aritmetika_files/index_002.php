/* generated javascript */
var skin = 'vector';
var stylepath = 'http://bits.wikimedia.org/skins-1.5';

/* MediaWiki:Common.js */
/*
<pre>
*/
/* tooltips and access keys */
ta = new Object();
ta['pt-userpage'] = new Array('.','Vaša korisnička stranica'); 
ta['pt-anonuserpage'] = new Array('.','Stranica anonimnog korisnika sa IP adresom'); 
ta['pt-mytalk'] = new Array('n','Vaša stranica za razgovor'); 
ta['pt-anontalk'] = new Array('n','Razgovor oko izmjena koje je načinio korisnik sa ove IP adrese'); 
ta['pt-preferences'] = new Array('','Vaše lično podešavanje opcija'); 
ta['pt-watchlist'] = new Array('l','Spisak stranica koje pratite.'); 
ta['pt-mycontris'] = new Array('y','Izlistajte vaš doprinos'); 
ta['pt-login'] = new Array('o','Poželjno je da se korisnici prijave ali nije obavezno.'); 
ta['pt-anonlogin'] = new Array('o','Poželjno je da se korisnici prijave ali nije obavezno.'); 
ta['pt-logout'] = new Array('o','Odjavite se'); 
ta['ca-talk'] = new Array('t','Razgovor o sadržaju ove stranice'); 
ta['ca-edit'] = new Array('i','Uredite ovu stranicu.'); 
ta['ca-addsection'] = new Array('+','Dodajte komentar na ovaj razgovor.'); 
ta['ca-viewsource'] = new Array('e','Ova stranica je zaštićena. Možete pogledati izvorni tekst.'); 
ta['ca-history'] = new Array('h','Starije verzije ove stranice.'); 
ta['ca-protect'] = new Array('=','Zaštitite ovu stranicu'); 
ta['ca-delete'] = new Array('b','Obrišite ovu stranicu'); 
ta['ca-undelete'] = new Array('b','Vratite sve izmjene koje su postojale na ovoj stranici prije njenog brisanja'); 
ta['ca-move'] = new Array('m','Preusmjerite ovu stranicu'); 
ta['ca-nomove'] = new Array('','Nemate privilegije da preusmjerite ovu stranicu'); 
ta['ca-watch'] = new Array('w','Dodajte ovu stranicu na listu članaka koje pratite'); 
ta['ca-unwatch'] = new Array('w','Uklonite ovu stranicu sa liste članaka koje pratite'); 
ta['search'] = new Array('f','Pretražujte ovaj Wiki'); 
ta['p-logo'] = new Array('','Početna strana'); 
ta['n-mainpage'] = new Array('z','Na početnu stranu'); 
ta['n-portal'] = new Array('','U vezi projekta, šta možete uraditi, gdje naći informacije'); 
ta['n-currentevents'] = new Array('','Novosti vezane za projekat'); 
ta['n-recentchanges'] = new Array('r','Nedavne izmjene, pogledajte na čemu drugi korisnici rade'); 
ta['n-randompage'] = new Array('x','Učitajte slučajno izabran članak'); 
ta['n-help'] = new Array('','Stranica za pomoć i uputstva.'); 
ta['n-sitesupport'] = new Array('','Podržite nas'); 
ta['t-whatlinkshere'] = new Array('j','Izlistajte sve stranice koje vode ovdje'); 
ta['t-recentchangeslinked'] = new Array('k','Nedavne izmjene na stranicama koje vode na ovu stranicu'); 
ta['feed-rss'] = new Array('','RSS feed za ovu stranicu'); 
ta['feed-atom'] = new Array('','Atom feed za ovu stranicu'); 
ta['t-contributions'] = new Array('','Pogledajte doprinos ovog korisnika'); 
ta['t-emailuser'] = new Array('','Pošaljite e-mail ovom korisniku'); 
ta['t-upload'] = new Array('u','Postavite slike ili druge medije'); 
ta['t-specialpages'] = new Array('q','Spisak svih stranica posebne namjene'); 
ta['ca-nstab-main'] = new Array('c','Pogledajte sadržaj'); 
ta['ca-nstab-user'] = new Array('c','Pogledajte korisnikovu stranicu'); 
ta['ca-nstab-media'] = new Array('c','Pogledajte media stranicu'); 
ta['ca-nstab-special'] = new Array('','Ovo je stranica posebne namjene, ne možete je urediti.'); 
ta['ca-nstab-wp'] = new Array('a','Pogledajte zaštićenu stranicu'); 
ta['ca-nstab-image'] = new Array('c','Pogledajte stranicu sa slikom'); 
ta['ca-nstab-mediawiki'] = new Array('c','Pogledajte sistemsku poruku'); 
ta['ca-nstab-template'] = new Array('c','Pogledajte šablon'); 
ta['ca-nstab-help'] = new Array('c','Pogledajte stranicu za pomoć'); 
ta['ca-nstab-category'] = new Array('c','Pogledajte stranicu za kategorizaciju');


/*</pre>
==Cookies==
<pre>*/
function SetCookie(cookieName, cookieValue) {
 var today = new Date();
 var expire = new Date();
 var nDays = 30;
 expire.setTime( today.getTime() + (3600000 * 24 * nDays) );
 document.cookie = cookieName + "=" + escape(cookieValue)
                 + ";expires="+expire.toGMTString();
}
  
function GetCookie(name) {
	var i =0;
	while (i < document.cookie.length) {
		if (document.cookie.substr(i,name.length) == name) {
			var valend = document.cookie.indexOf(";",i+name.length+1);
			if (valend == -1) {
				valend = document.cookie.length;
			}
			return unescape(document.cookie.substring(i+name.length+1,valend));
		}
		i = document.cookie.indexOf(" ", i) + 1;
		if (i == 0) break;
	}
}


/*</pre>
== IE scrollbar compatibility==
<pre>*/
/* Scripts specific to Internet Explorer */
 
if (navigator.appName == "Microsoft Internet Explorer")
{
    /** Internet Explorer bug fix **************************************************
     *
     *  Description: Fixes IE horizontal scrollbar bug
     *  Maintainers: [[User:Tom-]]?
     */
 
    var oldWidth;
    var docEl = document.documentElement;
 
    function fixIEScroll()
    {
        if (!oldWidth || docEl.clientWidth > oldWidth)
            doFixIEScroll();
        else
            setTimeout(doFixIEScroll, 1);
 
        oldWidth = docEl.clientWidth;
    }
 
    function doFixIEScroll() {
        docEl.style.overflowX = (docEl.scrollWidth - docEl.clientWidth < 4) ? "hidden" : "";
    }
 
    document.attachEvent("onreadystatechange", fixIEScroll);
    document.attachEvent("onresize", fixIEScroll);
 
 
    /**
     * Remove need for CSS hacks regarding MSIE and IPA.
     */
 
    if (document.createStyleSheet) {
        document.createStyleSheet().addRule('.IPA', 'font-family: "Doulos SIL", "Charis SIL", Gentium, "DejaVu Sans", Code2000, "TITUS Cyberbit Basic", "Arial Unicode MS", "Lucida Sans Unicode", "Chrysanthi Unicode";');
    }
 
 
    //Import scripts specific to Internet Explorer 6
    if (navigator.appVersion.substr(22, 1) == "6")
    {
        importScript("MediaWiki:Common.js/IE60Fixes.js")
    }
}

/** Main Page layout fixes *********************************************************
  *
  *  Description:        Various layout fixes for the main page, including an
  *                      additional link to the complete list of languages available
  *                      and the renaming of the 'Article' to to 'Main Page'.
  *  Maintainers:        [[User:AzaToth]], [[User:R. Koot]]
  */
 
if (wgPageName == 'Početna_strana' || wgPageName == 'Razgovor:Početna_strana') 
    addOnloadHook(function () {
        addPortletLink('p-lang', 'http://meta.wikimedia.org/wiki/List_of_Wikipedias',
                 'Svi jezici', 'interwiki-completelist', 'Spisak svih Wikipedija')
        var nstab = document.getElementById('ca-nstab-main')
        if (nstab && wgUserLanguage=='bs') {
            while (nstab.firstChild) nstab = nstab.firstChild
            nstab.nodeValue = 'Početna strana'
        }
    }
)

/* 
</pre>
==addLoadEvent==
<pre> */
function addLoadEvent(func) {
  if (window.addEventListener) 
    window.addEventListener("load", func, false);
  else if (window.attachEvent) 
    window.attachEvent("onload", func);
}



/* </pre>
==LinkFA==
<pre> */
function LinkFA() 
{
   for(var i=0; a = document.getElementsByTagName("span")[i]; i++) {
      if(a.className == "FA") {
         for(var j=0; b = document.getElementsByTagName("li")[j]; j++) {
            if(b.className == "interwiki-" + a.id) {
               b.className += " FA";
               b.title = "Odabrani članak";
            }
         }
      }
   }
}

addOnloadHook( LinkFA );

/* </pre>

==Page Numbering==
<pre> */
 //default setting, may be overridden by user
 var DisplayPageNumbersDefault = true;

 CookieDisplayPageNumbers = GetCookie ("DisplayPageNumbers")
 if (CookieDisplayPageNumbers ) {
   if (CookieDisplayPageNumbers == "false") DisplayPageNumbersDefault = false;
 }
 

/* </pre>

===PageNumbers===
<pre> */
function PageNumbers() {
   var indexNavigationBar = 0;
   // iterate over all < span >-elements until class "PageNumber" is found
   for(
           var i=0; 
           SpanElem = document.getElementsByTagName("span")[i]; 
           i++
       ) {
       // if found a page number
       if (SpanElem.className == "PageNumber") {
          SpanElem.style.display = 'none';
          var PageDisplay = document.createElement("li");
          PageDisplay.setAttribute('id', 't-pagenumberdisplay');
          var PageDisplayLink = document.createElement("a");

          PageNumberText = document.createTextNode("");
          PageDisplayLink.appendChild(PageNumberText);
          PageDisplay.appendChild(PageDisplayLink);

          var SpecialPageLink = document.getElementById("t-specialpages");
          SpecialPageLink.parentNode.appendChild(PageDisplay);
          displayPageNumbers(DisplayPageNumbersDefault);
          break;
       }
   }
 }


/* </pre>
===displayPageNumbers===
<pre> */
function displayPageNumbers(bool) {  
  SetCookie ("DisplayPageNumbers",bool);
  var PageDisplayLink =  document.getElementById("t-pagenumberdisplay").firstChild;;

   // iterate over all < span >-elements
   for(
           var i=0; 
           SpanElem = document.getElementsByTagName("span")[i]; 
           i++
       ) {
        // if found a page number
        if (SpanElem.className == "PageNumber") {
          // if page number shall be displayed
          if(bool==true && SpanElem.style.display=='none') {
            SpanElem.style.display = 'inline';
            //SpanElem.style.color = '#000000';
            //SpanElem.style.fontWeight = 'bold';
            PageDisplayLink.firstChild.data = ("Seitenzahlen ausblenden");
            PageDisplayLink.setAttribute('href', 'javascript:displayPageNumbers(!DisplayPageNumbersDefault);');
          }
          // if page number shall be hidden
          if(bool==false) {
            SpanElem.style.display = 'none';
            PageDisplayLink.firstChild.data = ("Seitenzahlen einblenden");
            PageDisplayLink.setAttribute('href', 'javascript:displayPageNumbers(!DisplayPageNumbersDefault);');

         }
      }
   }
 DisplayPageNumbersDefault = bool;
 }


/* </pre>
==Annotations==
<pre> */

 //default setting, may be overridden by user
 var DisplayAnnotationsDefault = true;

function Annotations() {
   var indexNavigationBar = 0;
   // iterate over all < span >-elements until class "Annotation" is found
   for(
           var i=0; 
           SpanElem = document.getElementsByTagName("span")[i]; 
           i++
       ) {
       // if found a annotation
       if (SpanElem.className == "Annotation") {
          SpanElem.style.display = 'none';
          var AnnotationDisplay = document.createElement("li");
          AnnotationDisplay.setAttribute('id', 't-annotationdisplay');
          var AnnotationDisplayLink = document.createElement("a");

          AnnotationText = document.createTextNode("");
          AnnotationDisplayLink.appendChild(AnnotationText);
          AnnotationDisplay.appendChild(AnnotationDisplayLink);

          var SpecialPageLink = document.getElementById("t-specialpages");
          SpecialPageLink.parentNode.appendChild(AnnotationDisplay);
          displayAnnotations(DisplayAnnotationsDefault);
          break;
       }
   }
}



/* </pre>
===displayAnnotations===
<pre> */

function displayAnnotations(bool) {

  var AnnotationDisplayLink =  document.getElementById("t-annotationdisplay").firstChild;;

   // iterate over all < span >-elements
   for(
           var i=0; 
           SpanElem = document.getElementsByTagName("span")[i]; 
           i++
       ) {
        // if found a page number
        if (SpanElem.className == "Annotation") {
          // if page number shall be displayed
          if(bool==true) {
            SpanElem.style.display = 'inline';
            AnnotationDisplayLink.firstChild.data = ("Anmerkungen ausblenden");
            AnnotationDisplayLink.setAttribute('href', 'javascript:displayAnnotations(!DisplayAnnotationsDefault);');
          }
          // if page number shall be hidden
          if(bool==false) {
            SpanElem.style.display = 'none';
            AnnotationDisplayLink.firstChild.data = ("Anmerkungen einblenden");
            AnnotationDisplayLink.setAttribute('href', 'javascript:displayAnnotations(!DisplayAnnotationsDefault);');

         }        
      }
   }
 DisplayAnnotationsDefault = bool;
}




/* </pre>
==LineBreaks==
<pre> */

 //default setting, may be overridden by user
 var DisplayLineBreaksDefault = true;

function LineBreaks() {
   var indexNavigationBar = 0;
   // iterate over all < span >-elements until class "LineBreak" is found
   for(
           var i=0; 
           SpanElem = document.getElementsByTagName("span")[i]; 
           i++
       ) {
       // if found a lbr
       if (SpanElem.className == "LineBreak") {
          SpanElem.style.display = 'none';
          var LineBreakDisplay = document.createElement("li");
          LineBreakDisplay.setAttribute('id', 't-linebreakdisplay');
          var LineBreakDisplayLink = document.createElement("a");

          LineBreakText = document.createTextNode("");
          LineBreakDisplayLink.appendChild(LineBreakText);
          LineBreakDisplay.appendChild(LineBreakDisplayLink);

          var SpecialPageLink = document.getElementById("t-specialpages");
          SpecialPageLink.parentNode.appendChild(LineBreakDisplay);
          displayLineBreaks(DisplayLineBreaksDefault);
          break;
       }
   }
}



/* </pre>
===displayLineBreaks===
<pre> */

function displayLineBreaks(bool) {

  var LineBreakDisplayLink =  document.getElementById("t-linebreakdisplay").firstChild;;

   // iterate over all < span >-elements
   for(
           var i=0; 
           SpanElem = document.getElementsByTagName("span")[i]; 
           i++
       ) {
        // if found a page number
        if (SpanElem.className == "LineBreak") {
          // if page number shall be displayed
          if(bool==true) {
            SpanElem.style.display = 'inline';
            LineBreakDisplayLink.firstChild.data = ("Zeilenumbrüche ausblenden");
            LineBreakDisplayLink.setAttribute('href', 'javascript:displayLineBreaks(!DisplayLineBreaksDefault);');
          }
          // if lbr shall be hidden
          if(bool==false) {
            SpanElem.style.display = 'none';
            LineBreakDisplayLink.firstChild.data = ("Zeilenumbrüche einblenden");
            LineBreakDisplayLink.setAttribute('href', 'javascript:displayLineBreaks(!DisplayLineBreaksDefault);');

         }        
      }
   }
 DisplayLineBreaksDefault = bool;
}






/* </pre>
==interwikiExtra==
<pre> */

function interwikiExtra() {
   // iterate over all <span>-elements
   for(var i=0; a = document.getElementsByTagName("span")[i]; i++) {
      // if found a linkInfo span
      if(a.className == "interwiki-info") {
         // iterate over all <li>-elements
         var count=0;
         
         for(var j=0; b = document.getElementsByTagName("li")[j]; j++) {
            if(b.className == "interwiki-" + a.id) {
               b.innerHTML = b.innerHTML + " "+a.title;
               if(a.title == "(OV)") { b.title = "Originaltext"; }
            }
         else if(b.className == "interwiki-" + a.id.substr(0,a.id.length-1)) {
               count = count+1;
               if(a.id.charAt(a.id.length-1) == count) {
                  b.innerHTML = b.innerHTML + " "+a.title;
               }
            }
         }
      }
      if(a.className == "AndereVersion") {
         p = a.title.indexOf("|");
         pvers = document.getElementById("p-version");
         if (pvers == null) {
           c = document.getElementById("column-one");
           c.innerHTML = c.innerHTML
             + "<div class=\"portlet\" id=\"p-version\">"
             + "<h5>Andere Versionen</h5>"
             + "<div class=\"pBody\">"
             + "<ul>"
             + "</ul>"
             + "</div>";
             pvers = document.getElementById("p-version");
           }
           e = pvers.getElementsByTagName("ul")[0]; 
           e.innerHTML = e.innerHTML 
             + "<li class=\"\"><a href='" 
             + a.title.substr(0,p)
             + "'>" + a.title.substr(p+1,a.title.length-1)+ "</a> " +"</li>"
      }

      if(a.className == "AnderesFormat") {
         p = a.title.indexOf("|");
         pvers = document.getElementById("p-format");
         if (pvers == null) {
           c = document.getElementById("column-one");
           c.innerHTML = c.innerHTML
             + "<div class=\"portlet\" id=\"p-format\">"
             + "<h5>Andere Formate</h5>"
             + "<div class=\"pBody\">"
             + "<ul>"
             + "</ul>"
             + "</div>";
             pvers = document.getElementById("p-format");
           }
           e = pvers.getElementsByTagName("ul")[0]; 
           e.innerHTML = e.innerHTML 
             + "<li class=\"\"><a href=':" 
             + a.title.substr(0,p)
             + "'>" + a.title.substr(p+1,a.title.length-1)+ "</a> " +"</li>"
      }

   }
}



/* </pre>
==BilingualLink==
<pre> */

function BilingualLink() {
     if( document.body.className.substring(0,4) != "ns-0" ) return;
     var doc_url = document.URL;
     var url = '';
     // iterate over all <li>-elements
     for(var j=0; b = document.getElementsByTagName("li")[j]; j++) {
          if(b.className.substring(0,10) == "interwiki-" ) {
                var lang = b.className.substring(10,b.className.length);
                if( doc_url.indexOf('?title=') != -1 ) { 
                    var qm  = doc_url.indexOf('&match=');
                    if( qm != -1 ) url = doc_url.substring(0,qm)+"&match="+lang;
                    else url = doc_url+"&match="+lang;
                } else {
                    var qm  = doc_url.indexOf('?');
                    if( qm != -1 ) url = doc_url.substring(0,qm)+"?match="+lang;
                    else url = doc_url+"?match="+lang;
                }
                b.innerHTML = b.innerHTML+
                "<a href='"+url+"'> ⇔</a>";
              }
          }
}





/* </pre>
==ProofReadLink==
<pre> */

function ProofReadLink () {

	// iterate over all < span >-elements until class "ProofRead" is found
	for(
		var i=0; 
		SpanElem = document.getElementsByTagName("span")[i]; 
		i++
	) {
		// if found a page number
		if (SpanElem.className == "ProofRead") {

			ImageSrc=SpanElem.title;

			var ProofReadTab = document.createElement("li");
			ProofReadTab.setAttribute('id', 'ca-proofread');
			var ProofReadTabLink = document.createElement("a");
			ProofReadTabLink.href=document.getElementById("ca-edit").firstChild.href + "&image="+ImageSrc;
			ProofReadTabText = document.createTextNode("Korrekturlesen");
			ProofReadTabLink.appendChild(ProofReadTabText);
			ProofReadTab.appendChild(ProofReadTabLink);

			var VersionLink = document.getElementById("ca-history");
			VersionLink.parentNode.appendChild(ProofReadTab);
			break;
		}
	}
}




/* </pre>
==Only If Editing==
<pre> */

 //Vordefinition für eigene Sonderzeichenleiste
 MyChar = new Array();
 MyCharText = new Array();
 MyCharEnd = new Array();
 MyCharDefault = new Array();


 //Im Bearbeitungsmodus?
 var isEditing = document.URL.indexOf("action=edit") > 0 || document.URL.indexOf("action=submit") > 0;

// ============================================================
 // BEGIN import Onlyifediting-functions (z.B. für Dropdown-Leiste zum Einfügen von Sonderzeichen)


 // Optionen für das Sonderzeichenmenü in [[MediaWiki:Edittools]]
 // wird in [[MediaWiki:Monobook.js]] ganz unten eingebunden
 
 // Diese Variablen können in den Benutzer-Javascripts angepasst werden




/* </pre>
===addEditButton===
<pre> */

//The cleaner way to add an editbar button.

  function addEditButton(imageFile, tagOpen, sampleText, tagClose, speedTip)
    {
        mwCustomEditButtons[mwCustomEditButtons.length] = {
	 "imageFile": "http://upload.wikimedia.org/wikipedia/" + 
			imageFile,
		"tagOpen": tagOpen,
		"sampleText": sampleText,
		"tagClose": tagClose,
		"speedTip": speedTip
	};
    }




/* </pre>
====addEditButtons====
<pre> */

//Don't wait for onload for adding the mwCustom buttons...build this table before the page loads, so wikibits.js knows to display them.

addEditButton( 'commons/3/30/Btn_toolbar_rayer.png', 
	'<s>', 'Prekriži', '</s>', 'Prekriži');

addEditButton( 'commons/8/88/Btn_toolbar_enum.png', 
	'# ', '1', '\n# 2\n# 3', 'Numerisana lista');

addEditButton( 'commons/1/11/Btn_toolbar_liste.png', 
	'* ', 'A', '\n* B\n* C', 'Lista');

addEditButton( 'commons/9/9e/Btn_toolbar_gallery.png', 
	'\n<gallery>\n', 'Slika:Slika.jpg|Opis', 
	'\nSlika:Neka druga slika.jpg|Opis\nSlika:Treća slika.jpg ' + 
	'|Opis\n</gallery>', 'Galerija');

addEditButton( 'commons/3/37/Btn_toolbar_commentaire.png', 
	'<!--', 'Komentar', '-->', 'Komentar');

addEditButton( 'commons/e/ee/Button_redirect-hr.png', 
	'#Preusmjeri [[', '{{subst:lcfirst:{{PAGENAME}}}}', 
	']]', 'Cilj preusmjeravanja');

addEditButton( 'commons/5/5f/Button_center.png', 
	'<center>', 'primjer', '</center>', 'Centrirani tekst');

addEditButton( 'commons/e/e9/Button_headline2.png', 
	'\n===', 'Drugi podnaslov', '===', 'Drugi podnaslov');

addEditButton( 'commons/8/8e/Button_shifting.png', ':', 
	'Pomakni u desno', ':', 'Pomakni u desno');

addEditButton( 'commons/1/17/Button_small_2.png', '<small>', 
	'Smanjen tekst', '</small>', 'Smanjen tekst');

addEditButton( 'commons/6/6a/Button_sup_letter.png', '<sup>', 
	'Faktor tekst', '</sup>', 'Faktor');

addEditButton( 'commons/a/aa/Button_sub_letter.png', '<sub>', 
	'Subscript', '</sub>', 'Subscript');

addEditButton( 'commons/9/93/Button_sub_link.png', 
	'[[Stranica#', 'Podnaslov', ']]', 'Podnaslov');

addEditButton( 'commons/f/fd/Button_blockquote.png', 
	'<blockquote style=&quot;border: 1px solid blue; padding: ' +
	'2em;&quot;>\n', 
	'primjer', '\n</blockquote>', 'Citat u okviru');

//addEditButton( 'commons/1/13/Button_enter.png', '<br />', '', '', 
//	'Novi red');

/* </pre>

===bsImprovedToolbar===
<pre> */

//============================================================
// Insertion de nouveaux boutons dans la barre d'outil
//============================================================

/**
 * Ajoute quelques boutons sur la barre d'outil
 * Inspiré de mon code précédent et des icônes sur he:
 * @author: fr:user:dake
 * @version: 0.1
 */
function bsImprovedToolbar()
{
 tooly = document.getElementById('toolbar');
 if ( (!tooly) ) return;


 var buttonAB = document.createElement("img");
	buttonAB.width = 23;
	buttonAB.height = 22;
	buttonAB.src = 'http://upload.wikimedia.org/wikipedia/commons/5/59/Button_replace.png';
	buttonAB.border = 0;
	buttonAB.alt = 'Zamjeni tekst';
	buttonAB.title = 'Zamjeni tekst'
	buttonAB.style.cursor = "pointer";
	buttonAB.onclick = function() {
		stringReplaceBox();
		return false;
	}

  tooly.appendChild(buttonAB);

}


 addLoadEvent(bsImprovedToolbar);






/* </pre>

===InsertTagsValue===
<pre> */

 //Autoinkrement-Tags
 function insertTagsValue(uchar, ucharend, uchardefault, ucharnr) {
 
	var txtarea = document.editform.wpTextbox1;
 
	// IE
	if (document.selection && !is_gecko) {
		var theSelection = document.selection.createRange().text;
 
	// Mozilla
	} else if(txtarea.selectionStart || txtarea.selectionStart == '0') {
		var replaced = false;
		var startPos = txtarea.selectionStart;
		var endPos = txtarea.selectionEnd;
		if (endPos-startPos)
			replaced = true;
		var scrollTop = txtarea.scrollTop;
		var theSelection = (txtarea.value).substring(startPos, endPos);
	}
	
	if (theSelection == "") {

		if(!(lastVal = GetCookie("CharDefaultValue-"+ ucharnr))) lastVal ="0";
		theSelection= parseInt(lastVal)+parseInt(uchardefault.substr(1));
		theSelection= theSelection.toString();
	}
 
	SetCookie("CharDefaultValue-"+ ucharnr,theSelection);
	insertTags(uchar,ucharend,theSelection);
 }




/* </pre>
===stringReplaceBox===
<pre> */

 function stringReplaceBox() {

	Valreplace=GetCookie ("StrReplace");
	Valreplacement=GetCookie ("StrReplacement");
	if (Valreplace && Valreplacement) {
		//Anführungszeichen ersetzen
		Valreplace=Valreplace.replace(/"/g,"&#34;");
		Valreplacement=Valreplacement.replace(/"/g,"&#34;");
	} else {
		Valreplace="";
		Valreplacement="";
	}

	PromptWin = window.open("about:blank", "PromptWin", "width=280,height=120,dependent=yes,location=no,menubar=no,resizable=yes,status=no,toolbar=no");
	PromptWin.focus();

	PromptWin.document.open();
	PromptWin.document.write("<title>Text ersetzen</title>");
	PromptWin.document.write("<body style=\"background-color: threedface;\">");
	PromptWin.document.write("<form id=\"replaceform\" name=\"replaceform\" method=POST action=\"javascript:void(0)\">");
	PromptWin.document.write("<center><table border=\"0\">");
	PromptWin.document.write("<tr><td style=\"font: message-box\">zamjeni:</td> <td><input type=TEXT name=\"valreplace\" value=\"" + Valreplace + "\" size=25 tabindex=\"1\"></td></tr>");
	PromptWin.document.write("<tr><td style=\"font: message-box\">sa:</td> <td><input type=TEXT name=\"valreplacement\" value=\"" + Valreplacement + "\" size=25 tabindex=\"2\"></td></tr></table>");
	PromptWin.document.write("<p><input type=SUBMIT value=\" Zamjeni \" tabindex=\"3\" onclick=\"opener.stringReplace(document.replaceform.valreplace.value,document.replaceform.valreplacement.value); self.close()\"> ");
	PromptWin.document.write("<input type=RESET value=\"Poništi\" tabindex=\"4\" onclick=\"self.close()\"></p>");
	PromptWin.document.write("</center></form></body>");
	PromptWin.document.close();
	PromptWin.document.replaceform.valreplace.select();
 }

 

 function stringReplace(inReplace,inReplacement) {

	SetCookie ("StrReplace",inReplace);
	SetCookie ("StrReplacement",inReplacement);
	var StrReplace = new RegExp(inReplace, "g");
	var StrReplacement=inReplacement;

	if (document.editform)
		var txtarea = document.editform.wpTextbox1;
	else {
		// some alternate form? take the first one we can find
		var areas = document.getElementsByTagName('textarea');
		var txtarea = areas[0];
	}
	txtarea.value=txtarea.value.replace(StrReplace,StrReplacement);
 }








/* </pre>
===ProofReading===
<pre> */


 //Height of ProofReadDiv
 var DivHeight=0;

 function ProofReading () {

	if (window.location.search.indexOf("image=") != -1) {
		var ImageString = window.location.search.substring(window.location.search.indexOf("image=")+6,window.location.search.length);

		if (ImageString != "") {
			TextBoxRows= document.getElementsByName("wpTextbox1")[0].getAttribute('rows');
			TextBoxRows=Math.ceil(TextBoxRows/2);
			document.getElementsByName("wpTextbox1")[0].setAttribute('rows',TextBoxRows);


			var ImageFrame = "<div id=\"ImageFrame\">" + ImageFrameContent(ImageString) + "</div>";
			document.getElementById("contentSub").innerHTML += ImageFrame
		}
	}
 }



/* </pre>
====ImageFrameContent====
<pre> */

 function ImageFrameContent(ImageString) {
	if (DivHeight == 0) {
		if(document.selection  && !is_gecko) {
		//IE: 
			DivHeight=Math.ceil(document.body.clientHeight*0.5)+"px";
			} else {
		//andere: 
			DivHeight=Math.ceil(window.innerHeight*0.4)+"px";
		}
	}
 
	var ZoomInIcon = "<a href=\"javascript:Zoom(50)\"><img src=\"http://upload.wikimedia.org/wikipedia/commons/4/48/Magnifier_zoom_in.png\" title=\"vergrö&szlig;ern\" width=24 height=24></a>";
	var ZoomOutIcon = "<a href=\"javascript:Zoom(-50)\"><img src=\"http://upload.wikimedia.org/wikipedia/commons/9/92/Magifier_zoom_out.png\" title=\"verkleinern\" width=24 height=24></a>";
	var ZoomStdIcon = "<a href=\"javascript:Zoom(0)\"><img src=\"http://upload.wikimedia.org/wikipedia/commons/7/79/Magnifier.png\" title=\"Fensterbreite\" width=24 height=24></a>";
 
	var ImageFrame = ZoomOutIcon + " " + ZoomStdIcon + " " + ZoomInIcon;
 
	var ImageApp = /\.png$|\.jpeg$|\.jpg$|\.gif$/;
	if (ImageApp.test(ImageString) == true) {
		ImageFrame += "<div style=\"overflow: scroll; height: " + DivHeight + "; width: 100%;\">";
		ImageFrame += "<img onerror=\"ImageError('"+ ImageString+"')\" id=\"ProofReadImage\" src=\""+ GetImageUrl(ImageString) +"\" alt=\""+ GetImageUrl(ImageString) +"\"";
		if (GetCookie("PrImageWidth")) {
			ImageFrame +="width = \"" + GetCookie("PrImageWidth") +"\"";
		}
		ImageFrame += "></div>";
	} else {
		ImageFrame += "<iframe id=\"ProofReadImage\" src=\""+ GetImageUrl(ImageString) +"\" style=\"height: " + DivHeight + "; width: 100%;\">";
	}
 return ImageFrame
 }



/* </pre>
====GetImageUrl====
<pre> */

 function GetImageUrl(name) {
 var retval = name;
 if (name.indexOf("http:") != 0) retval = "index.php/Special:Filepath/" + name;
 return retval;
 }

 function ImageError(imagename) {

	if (document.getElementById("ProofReadImage").src.indexOf("commons") == -1 && document.getElementById("ProofReadImage").src.indexOf("Special:Filepath") != -1) {
	//image not from commons
		document.getElementById("ProofReadImage").src = "http://commons.wikimedia.org/wiki/Special:Filepath/" + imagename;
	}

 }

 function Zoom(value) {
	PrImage = document.getElementById("ProofReadImage");
 
	if (value == 0) PrImage.width = document.getElementById("ImageFrame").offsetWidth-15;
	else PrImage.width=PrImage.width+value;
	SetCookie("PrImageWidth",PrImage.width);
	if(document.selection  && !is_gecko) {
		//IE: 
		document.getElementById("ImageFrame").innerHTML = ImageFrameContent(PrImage.src);
	}

 }







/* </pre>
===chooseCharSubset===
<pre> */

 // CharSubset-Auswahl
 function chooseCharSubset(ss) {
    s = parseInt( ss );
    if ( isNaN(s) ) s = 0;
	if (SpecCharsAccesskeys.length==0) {
		if (is_opera) SpecCharsAccesskeys = new Array("!","\"","§","$","%","&","/","(",")","=");
		else SpecCharsAccesskeys = new Array("1","2","3","4","5","6","7","8","9","0","!","\"","§","$","%","&","/","(",")","=");
	}
	if (s>=0) {
		var l = document.getElementById('editpage-specialchars').getElementsByTagName('p');
		for (var i = 0; i < l.length ; i++) {
			if (i==s) {
				l[i].style.display = 'inline';  
				SetArrayAccessKeys(l[i].getElementsByTagName('a'),SpecCharsAccesskeys);
			} else l[i].style.display =  'none';
		}
	  SetCookie('CharSubset', s);
	} 
 }

/* </pre>

===SetArrayAccessKeys===
<pre> */

// Ein Array von Accesskeys an ein Array von Elementen
 function SetArrayAccessKeys(elements, keys) {
 	for (var i =0; i < elements.length;i++) {
		if (i < keys.length) {
			elements[i].setAttribute("accessKey",keys[i]);
			elements[i].setAttribute("title","alt-"+keys[i]);
		} else {
			elements[i].setAttribute("accessKey","");
			elements[i].setAttribute("title","");
		}
	}
 }





/* </pre>
===AddMyChars===
<pre> */

 //Vorfunktion für eigene Sonderzeichenleiste, nutzt globale Variablen
 function AddMyChars() {
  if (MyChar[0]) AddMyCharsDo(MyChar, MyCharEnd, MyCharText, MyCharDefault);
 }

 //Eigene Sonderzeichenliste
 function AddMyCharsDo(thechar, thecharend, thechartext, thechardefault) {
	var specialcharslist = document.getElementById('specialchars');
 
	var addtext = "<p class=\"specialbasic\" id=\"Eigene\" title=\"Eigene\" style=\"display: none;\">\n\r";
	addtext += "Eigene Zeichen:\n\r";
	addtext += "<font style=\"text-decoration: none;\" face=\"Arial Unicode MS,Lucida Sans Unicode,MS Mincho,Arial,sans-serif\">";
  
	for (var i = 0; i < thechar.length; i++) {
		if (!thecharend[i]) thecharend[i]="";
		if (!thechardefault[i]) thechardefault[i]="";
		jsfunction ="insertTags('" + thechar[i] + "','" + thecharend[i] + "','" +  thechardefault[i] +"')";
		//Autoinkrement-Funktion einsetzen
		if (thechardefault[i].charAt(0) == "+" && !isNaN(parseInt(thechardefault[i].substr(1)))) {
			jsfunction = "insertTagsValue('" + thechar[i] + "','" + thecharend[i] + "','" +  thechardefault[i] + "','" + i +"')";
		}
		if (!thechartext[i]) thechartext[i] = thechar[i]+" "+thecharend[i];
		addtext += "<a href=\"javascript:" +jsfunction +"\">" + thechartext[i] + "</a>\n\r";
	}
	addtext += "</font></p>";
	specialcharslist.innerHTML = addtext+specialcharslist.innerHTML;
 }





/* </pre>
===addCharSubsetMenu===
<pre> */

/*
DANGER-MOUSE NOTE: This code is <<<VERY>>> sensitive to [[MediaWiki:Edittools]] changes!  Make sure there are no <span>s only <div>s.  Make sure there is no <p></p> at top!
*/

 SpecCharsAccesskeys = new Array();

// Combined cross-browser features of [[:zh:MediaWiki:Monobook.js]]...
function addCharSubsetMenu() {
         var SpecCharsMove = true;
	 var edittools = document.getElementById('editpage-specialchars');
	 if (edittools) {
		 var name;
		 var menu=document.createElement("select");
		 menu.style.display="inline";
		 var line = edittools.getElementsByTagName('p');
		 for (var i = 0; i < line.length ; i++) {
			if (line[i].className == "specialbasic" || line[i].className == "speciallang") {
			 if (line[i].title) name=line[i].title;
			 else name = line[i].id;
			 menu.options[menu.options.length]=new Option(name);
			}
		 }

		 menu.onchange=function() {chooseCharSubset(this.selectedIndex);} ;
		if (SpecCharsMove) {
		 edittools.insertBefore(menu,edittools.firstChild);
		} else {
		 edittools.insertAfter(menu,edittools.firstChild);
		}

		var stdsubset = 0;
		if (GetCookie ("CharSubset")) stdsubset = parseInt( GetCookie ("CharSubset") );
		if ( isNaN(stdsubset) ) stdsubset = 0;
		menu.options[stdsubset].selected = true;
		chooseCharSubset(stdsubset);

	//Gleicher Tabindex für alle Elemente der Toolbar
	var charlinks = document.getElementById('toolbar').getElementsByTagName('a');
	for (var i=0; i < charlinks.length; i++) {
		charlinks[i].setAttribute("tabindex",8);
	}
      } //end if (edittools)
 }

/* </pre>

===elementMoveto===
<pre> */

 //from [[:zh:MediaWiki:Monobook.js]]
 function elementMoveto(node, refNode, pos) {
	 if(node && refNode) {
		 var parent = refNode.parentNode;
		 if (pos && pos == 'after') refNode=refNode.nextSibling;
		 try {
		     parent.insertBefore(node, refNode);
		 } catch (DOMException) {};
	 }
 }



/* </pre>
===fixToolbar===
<pre> */

 //from [[:zh:MediaWiki:Monobook.js]]
 function fixToolbar(){
	 var wpEditToolbar = document.getElementById("toolbar");
	 var dropdownListEditTools = document.getElementById("dropdownListEditTools");
	 elementMoveto(dropdownListEditTools , wpEditToolbar , 'after' );
	 if (dropdownListEditTools) dropdownListEditTools.style.display="block";
	 var editspecialchars = document.getElementById("editpage-specialchars");
	 elementMoveto( editspecialchars, wpEditToolbar, 'after' ); 	 
 }




/* </pre>
===customizeWikipedia===
<pre>  */

 // Menü-Einfügung
 function customizeWikipedia() {
	AddMyChars();
	addCharSubsetMenu();
        fixToolbar();
 }

 
 addLoadEvent(customizeWikipedia);
 addLoadEvent(ProofReading);

 
 // END import Onlyifediting-functions
 // ============================================================

addLoadEvent( LinkFA );
 //addLoadEvent( createNavigationBarToggleButton );
addLoadEvent( interwikiExtra );
addLoadEvent( BilingualLink );
addLoadEvent( PageNumbers );
addLoadEvent( Annotations );
addLoadEvent( LineBreaks );
addLoadEvent( ProofReadLink );




/* </pre>

==mainpg==
<pre> */

//Main page tab no longer says article
function mainpg() 
{
var site = location.href;
if (site == 'http://bs.wikipedia.org/wiki/Početna_strana')
  {
      if(document.getElementById('ca-nstab-main'))
      {
      document.getElementById('ca-nstab-main').firstChild.innerHTML = 'početna strana';
      }   
  }
else if(document.title.indexOf("Početna strana") != -1)
  {
      if(document.getElementById('ca-nstab-main'))
      {
      document.getElementById('ca-nstab-main').firstChild.innerHTML = 'početna strana';
      }   
  }
}
addOnloadHook(mainpg);



/* </pre>

==doRedirect==
<pre> */

/* Redirect if a case-insensitive search on an external link is found */
function doRedirect() {
  dym = document.getElementById('did-you-mean')
   if ( dym ) {
      var dymtarget = dym.firstChild.title ;
      var target = dymtarget ;
      pagetitle = document.getElementsByTagName('h1').item(0).firstChild.nodeValue;
      if (pagetitle == target) {
        alert('No looping allowed.');
        return;
      }
      if ( pagetitle.toLowerCase().replace(/[^a-z]/g, "") != target.toLowerCase().replace(/[^a-z]/g, "") ) {
        alert(target + " does not match " + pagetitle);
        return;
      }
      if ( pagetitle.search(/Editing /g) != -1 ) return;
      pagenamee = pagetitle.replace(/\ /g, "_");
   document.location.replace( 'http://bs.wikipedia.org/wiki/Posebno:Search/' + pagenamee ) ;
   }
}


/* </pre>

==fixEditSectionWikifiedLinks==
<pre> */

// edit-section still doesn't return to correct spot if link contains a [[wikified]] term.
function fixEditSectionWikifiedLinks() {
  if (/\.5B/.test(window.location.href)) {
   var url=window.location.href.replace(/.5B.5B:/g,"").replace(/.5B/g, "").replace(/.5D/g, "");
   window.location = url;
  }
  //removed check for 7B/7D
}



/* </pre>
==mainCustomizeWikipedia==
<pre> */

/* do any Wikipedia-specific customizations */
function mainCustomizeWikipedia() {
  doRedirect();
  fixEditSectionWikifiedLinks();
}
addLoadEvent(mainCustomizeWikipedia) ;



/* </pre>

==Kill Main Page==
<pre> */

//Sakrij "Početna strana" naslov
 var mpTitle = "Početna strana";
 var isMainPage = (document.title.substr(0, document.title.lastIndexOf(" - ")) == mpTitle);
 var isDiff = (document.location.search && (document.location.search.indexOf("diff=") != -1 || document.location.search.indexOf("oldid=") != -1));

 if (isMainPage && !isDiff) document.write('<style type="text/css">/*<![CDATA[*/ #lastmod, #siteSub, #contentSub, h1.firstHeading { display: none !important; } /*]]>*/</style>');

setModifySectionStyle = function()
{
try {
        if (!(typeof oldEditsectionLinks == 'undefined' || oldEditsectionLinks == false)) return;
        var spans = document.getElementsByTagName("span");
        for (var s = 0; s < spans.length; ++s) {
                var span = spans[s];
                if (span.className == "editsection") {
                        span.style.fontSize = "xx-small";
                        span.style.fontWeight = "normal";
                        span.style.cssFloat = span.style.styleFloat = "none";
                        span.className = "editsectionmoved";
                        span.parentNode.appendChild(document.createTextNode(" "));
                        span.parentNode.appendChild(span);
                }
        }
} catch (e) { /* something went wrong */ }
}
addOnloadHook(setModifySectionStyle);



/* </pre> */
 // ============================================================
 // BEGIN pageview counter
 // 	Please talk to User:LeonWeber before changing anything or 
 // 	if there are any issues with that.
 // 	Please do NOT install this on a different site without 
 // 	Talking to him before.
 
 // this should be adjusted to a good value.
 // BE CAREFULL, you will break zedler if it's too low!
 // And then DaB. will kill Leon :-(
 var disable_counter = 0;
 var counter_factor = 5;
 
 function pgcounter_setup()
 {
 	if(disable_counter == 0)
 	{
 		var url = window.location.href;
 		if(Math.floor(Math.random()*counter_factor)==4)  // the probability thing
  		{
  			if(wgIsArticle==true || wgArticleId==0) // do not count history pages etc.
 			{
 				var pgcountNs = wgCanonicalNamespace;
 				if(wgCanonicalNamespace=="")
 				{
 					pgcountNs = "0";
 				}
  				var cnt_url = "http://pgcount.wikimedia.de/index.png?ns=" + pgcountNs + "&title=" + encodeURI(wgTitle) + "&factor=" + counter_factor + "&wiki=bswiki";
 				var img = new Image(); 
 				img.src = cnt_url;
 			}
 		}
 	}
 }
 // Do not use aOnloadFunctions[aOnloadFunctions.length] = pgcounter_setup;
 //  (or other onload functions), some browsers don't like that.
 pgcounter_setup();
 
 // END pageview counter 
 // ============================================================

/* Configuration for "star" logo at the top of Featured Articles */

function StarFA() {
   if (document.getElementById("FA")) {
      // Monobook.css will take over styling from here
      document.body.className += " FA";
      // Iterate over all <h1> elements - this loop is optional
      for (var i = 0; a = document.getElementsByTagName("h1")[i]; i++) {
         // Apply a tooltip to the article title, which includes the little star
         if (a.className == "firstHeading") {
            a.title = "Ovaj članak ima status odabranog članka";
         }
      }
   }
}

addLoadEvent(StarFA);

/* Any JavaScript here will be loaded for all users on every page load. */
//<source lang="javascript">

/** JSconfig (old version, to be replaced soon) ************
 * Global configuration options to enable and disable specific
 * script features from [[MediaWiki:Common.js]]
 * Override these default settings in your [[Special:Mypage/monobook.js]]
 * for Example: JSconfig.loadAutoInformationTemplate = false;
 *
 *  Maintainer: [[User:Dschwen]]
 */

var JSconfig_old =
{
 loadAutoInformationTemplate : true,
 specialSearchEnhanced : true,
 subPagesLink : true,
 attributeSelf : true,
 userUploadsLink : true
}

/** includePage ************
 * force the loading of another JavaScript file
 *
 * Author:           [[:en:User:Dschwen|User:Dschwen]]
 */
 
function includePage( name )
{
 document.write('<script type="text/javascript" src="' + wgScript + '?title='
  + name 
  + '&action=raw&ctype=text/javascript"><\/script>' 
 );
}

// Scripts for Special:Upload have been moved to [[MediaWiki:Upload.js]]
if ( (wgPageName == 'Special:Upload') || (wgPageName == 'Posebno:Upload') ) 
{
 includePage( 'MediaWiki:Upload.js' );
}

/** WikiMiniAtlas *******************************************************
   *
   *  Description: WikiMiniAtlas is a popup click and drag world map.
   *               This script causes all of our coordinate links to display the WikiMiniAtlas popup button.
   *               The script itself is located on meta because it is used by many projects.
   *               See [[Meta:WikiMiniAtlas]] for more information. 
   *  Created by: [[User:Dschwen]]
   */
 
document.write('<script type="text/javascript" src="' 
     + 'http://meta.wikimedia.org/w/index.php?title=MediaWiki:Wikiminiatlas.js' 
     + '&action=raw&ctype=text/javascript&dontcountme=s"></script>');


/** Collapsible tables *********************************************************
 *
 *  Description: Allows tables to be collapsed, showing only the header. See
 *               [[Wikipedia:NavFrame]].
 *  Maintainers: [[User:R. Koot]]
 */
 
var autoCollapse = 2;
var collapseCaption = "sakrij";
var expandCaption = "pokaži";
 
function collapseTable( tableIndex )
{
    var Button = document.getElementById( "collapseButton" + tableIndex );
    var Table = document.getElementById( "collapsibleTable" + tableIndex );
 
    if ( !Table || !Button ) {
        return false;
    }
 
    var Rows = Table.rows;
 
    if ( Button.firstChild.data == collapseCaption ) {
        for ( var i = 1; i < Rows.length; i++ ) {
            Rows[i].style.display = "none";
        }
        Button.firstChild.data = expandCaption;
    } else {
        for ( var i = 1; i < Rows.length; i++ ) {
            Rows[i].style.display = Rows[0].style.display;
        }
        Button.firstChild.data = collapseCaption;
    }
}
 
function createCollapseButtons()
{
    var tableIndex = 0;
    var NavigationBoxes = new Object();
    var Tables = document.getElementsByTagName( "table" );
 
    for ( var i = 0; i < Tables.length; i++ ) {
        if ( hasClass( Tables[i], "collapsible" ) ) {
 
            /* only add button and increment count if there is a header row to work with */
            var HeaderRow = Tables[i].getElementsByTagName( "tr" )[0];
            if (!HeaderRow) continue;
            var Header = HeaderRow.getElementsByTagName( "th" )[0];
            if (!Header) continue;
 
            NavigationBoxes[ tableIndex ] = Tables[i];
            Tables[i].setAttribute( "id", "collapsibleTable" + tableIndex );
 
            var Button     = document.createElement( "span" );
            var ButtonLink = document.createElement( "a" );
            var ButtonText = document.createTextNode( collapseCaption );
 
            Button.className = "collapseButton";  //Styles are declared in Common.css
 
            ButtonLink.style.color = Header.style.color;
            ButtonLink.setAttribute( "id", "collapseButton" + tableIndex );
            ButtonLink.setAttribute( "href", "javascript:collapseTable(" + tableIndex + ");" );
            ButtonLink.appendChild( ButtonText );
 
            Button.appendChild( document.createTextNode( "[" ) );
            Button.appendChild( ButtonLink );
            Button.appendChild( document.createTextNode( "]" ) );
 
            Header.insertBefore( Button, Header.childNodes[0] );
            tableIndex++;
        }
    }
 
    for ( var i = 0;  i < tableIndex; i++ ) {
        if ( hasClass( NavigationBoxes[i], "collapsed" ) || ( tableIndex >= autoCollapse && hasClass( NavigationBoxes[i], "autocollapse" ) ) ) {
            collapseTable( i );
        } 
        else if ( hasClass( NavigationBoxes[i], "innercollapse" ) ) {
            var element = NavigationBoxes[i];
            while (element = element.parentNode) {
                if ( hasClass( element, "outercollapse" ) ) {
                    collapseTable ( i );
                    break;
                }
            }
        }
    }
}
 
addOnloadHook( createCollapseButtons );

/**
  * Dynamic Navigation Bars (experimantal)
  */
 
 // set up the words in your language
 var NavigationBarHide = '[ Sakrij ]';
 var NavigationBarShow = '[ Pokaži ]';
 
 // set up max count of Navigation Bars on page,
 // if there are more, all will be hidden
 // NavigationBarShowDefault = 0; // all bars will be hidden
 // NavigationBarShowDefault = 1; // on pages with more than 1 bar all bars will be hidden
 var NavigationBarShowDefault = 1;
 
 
 // shows and hides content and picture (if available) of navigation bars
 // Parameters:
 //     indexNavigationBar: the index of navigation bar to be toggled
 function toggleNavigationBar(indexNavigationBar)
 {
   var NavToggle = document.getElementById("NavToggle" + indexNavigationBar);
   var NavFrame = document.getElementById("NavFrame" + indexNavigationBar);
 
   if (!NavFrame || !NavToggle) {
       return false;
   }
 
   // if shown now
   if (NavToggle.firstChild.data == NavigationBarHide) {
       for (
               var NavChild = NavFrame.firstChild;
               NavChild != null;
               NavChild = NavChild.nextSibling
           ) {
           if (NavChild.className == 'NavPic') {
               NavChild.style.display = 'none';
           }
           if (NavChild.className == 'NavContent') {
               NavChild.style.display = 'none';
           }
       }
   NavToggle.firstChild.data = NavigationBarShow;
 
   // if hidden now
   } else if (NavToggle.firstChild.data == NavigationBarShow) {
       for (
               var NavChild = NavFrame.firstChild;
               NavChild != null;
               NavChild = NavChild.nextSibling
           ) {
           if (NavChild.className == 'NavPic') {
               NavChild.style.display = 'block';
           }
           if (NavChild.className == 'NavContent') {
               NavChild.style.display = 'block';
           }
       }
   NavToggle.firstChild.data = NavigationBarHide;
   }
 }
 
 // adds show/hide-button to navigation bars
 function createNavigationBarToggleButton()  {
   var navFrames = getElementsByClassName( document, 'div', 'NavFrame' );
   var hideAll = NavigationBarShowDefault < navFrames.length;
 
   for( var i = 0; i < navFrames.length; i++ ) {
      var NavFrame = navFrames[i];
      NavFrame.setAttribute( 'id', 'NavFrame' + i );
      var NavToggle = document.createElement( 'a' );
      NavToggle.className = 'NavToggle';
      NavToggle.setAttribute('id', 'NavToggle' + i);
      NavToggle.setAttribute( 'href', 'javascript:toggleNavigationBar(' + i + ');' );
      var NavToggleText = document.createTextNode( NavigationBarHide );
      NavToggle.appendChild( NavToggleText );
 
      var NavHead = getElementsByClassName( NavFrame, 'div', 'NavHead' )[0];
      NavHead.appendChild( NavToggle );
 
      var NavContent = getElementsByClassName( NavFrame, 'div', 'NavContent' )[0];
      if ( hideAll || NavFrame.className == 'NavFrame Hidden' || NavContent.style.display == 'none' ) {
         toggleNavigationBar( i );
      }
   }
 }
 
 addOnloadHook(createNavigationBarToggleButton);

/* Test if an element has a certain class **************************************
 *
 * Description: Uses regular expressions and caching for better performance.
 * Maintainers: [[User:Mike Dillon]], [[User:R. Koot]], [[User:SG]]
 */
 
var hasClass = (function () {
    var reCache = {};
    return function (element, className) {
        return (reCache[className] ? reCache[className] : (reCache[className] = new RegExp("(?:\\s|^)" + className + "(?:\\s|$)"))).test(element.className);
    };
})();

/* MediaWiki:Vector.js */
/* Any JavaScript here will be loaded for users using the Vector skin */