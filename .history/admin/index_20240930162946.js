$(". bi-pencil-fill").click(function(){
    $(".align-middle").find('tr').eq(this.value).each(function(){
        $("#prodCategory").val($(this).find('td').eq(1).text());
        $(".btn-primary").val($(this).find('td').eq(0).text());

});
$(".btn-primary").attr("name","update");
});