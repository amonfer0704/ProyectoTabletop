/**
 * Confirmación para que el usuario decida si quiere borrar la partida o no
 */
window.addEventListener("load", function(){
    var enlaces = document.getElementsByClassName("borrar");
    for(var i = 0; i < enlaces.length; i++){
        enlaces[i].addEventListener("click", function(e){
            if(!confirm("¿Seguro que quieres borrar esta partida?")){
                e.preventDefault();
            }
        })
    }
})