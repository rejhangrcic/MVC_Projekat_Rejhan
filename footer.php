</div>
<script>
function confirmDelete() {
    return confirm('Da li sigurno želiš obrisati ovaj zapis?');
}

function validateStudentForm() {
    var name = document.getElementById('name').value.trim();
    var email = document.getElementById('email').value.trim();
    var predmet = document.getElementById('predmet_id');

    if (name === '') {
        alert('Unesi ime i prezime.');
        return false;
    }
    if (email === '' || email.indexOf('@') === -1) {
        alert('Unesi ispravan email.');
        return false;
    }
    if (predmet && predmet.value === '') {
        alert('Odaberi predmet.');
        return false;
    }
    return true;
}

function filterTable(inputId, tableId) {
    var filter = document.getElementById(inputId).value.toLowerCase();
    var rows = document.querySelectorAll('#' + tableId + ' tbody tr');

    for (var i = 0; i < rows.length; i++) {
        var text = rows[i].innerText.toLowerCase();
        rows[i].style.display = text.indexOf(filter) > -1 ? '' : 'none';
    }
}
</script>
</body>
</html>
