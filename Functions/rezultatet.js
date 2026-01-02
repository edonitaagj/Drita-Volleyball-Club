$(document).ready(function() {
    $(".bliTani").click(function() {
        let ekipet = $(this).data("ekipet");
        let setet = $(this).data("setet").split(",");

        $("#mEkipet").text(ekipet);
        $("#mData").text($(this).data("data"));
        $("#mOra").text($(this).data("ora"));
        $("#mSalla").text($(this).data("salla"));
        $("#mYlli").text($(this).data("ylli"));

        $("#s1").text(setet[0]); $("#s2").text(setet[1]);
        $("#s3").text(setet[2]); $("#s4").text(setet[3]); $("#s5").text(setet[4]);

        $("#Nndeshja").fadeIn(300).css("display", "flex");
    });

    $("#mbyllNdeshjen").click(function() { $("#Nndeshja").fadeOut(200); });
});

function kerkoGjithçka() {
    let filter = $("#inputKerko").val().toUpperCase();
    
    // search ndeshje
    $("#trupiTabeles tr").each(function() {
        $(this).toggle($(this).text().toUpperCase().indexOf(filter) > -1);
    });

    $(".katroriProd").each(function() {
        $(this).toggle($(this).find(".titulliProd").text().toUpperCase().indexOf(filter) > -1);
    });
}