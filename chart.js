"use strict";

// ----------------------------------------------------------------------
window.onload = function(){
	const handler = 'http://br.local/rawdata.json.php';
	fetch(handler+'?bd=27.05.1970&from=28.06.2024&period=5')
		.then((response) => {
		 return response.json();
			}).then((rawdata) => {
				console.log(rawdata);
				plot(rawdata)
				});
}
// ----------------------------------------------------------------------
/*
window.onresize = function(){
//	1. remove all children from "chart" before, then redraw!

//  const myNode = document.getElementById("chart");

//  while (myNode.lastElementChild) {
//    myNode.removeChild(myNode.lastElementChild);
//  }
const chart = document.getElementById("chart");
	console.log("Resized", chart);
	chart.textContent = "";
	console.log("Cleared", chart);

	plot(rawdata);
}
*/

// ----------------------------------------------------------------------

function Bar(id, value,X,Y,W,H,classname) {
	var bar = document.createElementNS("http://www.w3.org/2000/svg", "g");
	bar.setAttribute("id", id);

	var rect = document.createElementNS("http://www.w3.org/2000/svg", "rect");
   rect.setAttribute("x", X);
   rect.setAttribute("y", Y);
   rect.setAttribute("width", W);
   rect.setAttribute("height", H);
   rect.setAttribute("class", classname);
   rect.setAttribute("data-"+classname, value);

   	var anim0 = document.createElementNS("http://www.w3.org/2000/svg", "animate");
   	anim0.setAttribute("attributeName","y");
   	anim0.setAttribute("values", value < 0 ? `100%;${Y}` : `0;${50+value/2}%;50%`);
   	anim0.setAttribute("dur",(Math.random()+0.1).toFixed(1)+"s");
   	anim0.setAttribute("fill","freeze");
   	rect.appendChild(anim0);

    var anim1 = document.createElementNS("http://www.w3.org/2000/svg", "animate");
   	anim1.setAttribute("attributeName","height");
	anim1.setAttribute("values",`0;${H}`);
   	anim1.setAttribute("dur", (Math.random()+0.1).toFixed(1)+"s");
   	anim1.setAttribute("fill","freeze");
   	rect.appendChild(anim1);

   bar.appendChild(rect);

	var datum = document.createElementNS("http://www.w3.org/2000/svg", "text");
	datum.setAttribute("x", X + 6);
	datum.setAttribute("y", "51%");
	datum.appendChild(document.createTextNode(value.toFixed(1)));
	datum.style.fontFamily = "Courier New";
	datum.style.fontSize = "80%";

	//bar.appendChild(datum);

   return bar;
}

// ----------------------------------------------------------------------
function plot(src) {

	var chart = document.getElementById("chart");

	var dw = chart.getBBox().width / (3 * src.length);
		var dh = chart.getBBox().height;
	//console.log(dw,dh);

	var currentX = 0;

	const bars = src.map((val, idx, arr)=>{

		var g = document.createElementNS("http://www.w3.org/2000/svg", "g");
		var x1 = currentX, x2 = x1 + dw, x3 = x2 + dw;

		g.appendChild(Bar("P" + idx, val.P, x1, val.P > 0 ? "50%" : 50 + val.P/2 + "%", dw, Math.abs(val.P) /2 + "%", "phisical"));
		g.appendChild(Bar("E" + idx, val.E, x2, val.E > 0 ? "50%" : 50 + val.E/2 + "%", dw, Math.abs(val.E) /2 + "%", "emotional"));
		g.appendChild(Bar("I" + idx, val.I, x3, val.I > 0 ? "50%" : 50 + val.I/2 + "%", dw, Math.abs(val.I) /2 + "%", "intellectual"));

		var brdate = document.createElementNS("http://www.w3.org/2000/svg", "text");
		brdate.setAttribute("x", x1);
		brdate.setAttribute("y", "50%");
		brdate.appendChild(document.createTextNode(val.D));
		brdate.style.fontFamily = "Courier New";
		brdate.style.fontSize = "100%";

		g.appendChild(brdate)

		currentX = x3 + dw;

		return g;
	}).forEach((c,i,bar)=>{
		//console.log(c);
		chart.appendChild(c);
	})
};
