//restart game button
var restart = document.getElementById("b");
//grabs all squares
var squares =document.querySelectorAll("td");

function clearBoard(){
	for (var i = 0; i < squares.length; i++){
	 squares[i].textContent = "";
	}
 }

restart.addEventListener("click", clearBoard);

    //check square markup
function changeMarker(){
	if (this.textContent === ""){
 this.textContent = "x";
   }else if (this.textContent === "x"){
   	  this.textContent = 'o';
   }else{
   	this.textContent = "";
   } 
}
for (var i = 0; i < squares.length; i++){
squares[i].addEventListener("click", changeMarker);
}






// var cellOne = document.querySelector("#one");
      // cellOne.addEventListener("click", function(){
   // if (this.textContent === ""){
   	    // this.textContent = "x";
   // }else if (this.textContent === "x"){
   	  // this.textContent = 'o';
   // }else{
   	// this.textContent = "";
   // } 
// });