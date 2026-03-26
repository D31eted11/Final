function showHint(str){
    if (str.length == 0) {
        document.getElementById("txtHint").innerHTML = " ";
        return;
    } else {
        var xmlhttp = new XMLHttpRequest();

        xmlhttp.onreadystatechange = function (){
            if (this.readyState == 4 && this.status == 200) {
                var uic = document.getElementById("txtHint")
                uic.innerHTML = this.responseText;
            }
        };
        xmlhttp.open("GET", "Models/livesearch.php?q=" + str, true);
        xmlhttp.send();
    }
}