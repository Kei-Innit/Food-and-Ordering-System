<!-- Fungsi mengubah saiz tulisan bagi kepelbagaian pengguna -->
<script>
function ubahSaiz(gandaan) {
    // Mendapatkan elemen dengan id "saiz"
    var size = document.getElementById("saiz");
    
    // Mendapatkan saiz semasa tulisan pada jadual
    var saizSemasa = parseFloat(window.getComputedStyle(size).fontSize) || 16;
    
    if (gandaan === 2) {
        size.style.fontSize = "1em";
    } else {
        size.style.fontSize = (saizSemasa + (gandaan * 2.8)) + "px";
    }
}
</script>

<!-- Kod untuk butang mengubah saiz tulisan -->
<div>
    Ubah saiz tulisan |
    <input type="button" value="Reset" onclick="ubahSaiz(2)" />
    <input type="button" value="+" onclick="ubahSaiz(1)" />
    <input type="button" value="-" onclick="ubahSaiz(-1)" />
</div>

<button onclick="window.print()">Cetak</button>