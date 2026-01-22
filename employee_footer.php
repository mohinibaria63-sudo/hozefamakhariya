<script>
function updateClock(){
    const d = new Date();
    const el = document.getElementById('clock');
    if(el){
        el.innerText =
            String(d.getHours()).padStart(2,'0') + ":" +
            String(d.getMinutes()).padStart(2,'0') + ":" +
            String(d.getSeconds()).padStart(2,'0');
    }
}
setInterval(updateClock,1000);
updateClock();
</script>

</body>
</html>
