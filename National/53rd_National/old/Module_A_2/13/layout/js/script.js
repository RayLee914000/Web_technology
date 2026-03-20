// Input your code
$(function(){
    $(".group-sortable").disableSelection().sortable({
        connectWith: ".group-sortable",
        start:function(event,ui){
            ui.item.addClass("moving")
        },
        stop:function(event,ui){
            ui.item.removeClass("moving")
        }
    })
})