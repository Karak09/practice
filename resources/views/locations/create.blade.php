<h3>Add Location</h3>

<form method="POST" action="/locations/store">
@csrf

Name:
<input type="text" name="name" required><br><br>

Mode:
<select name="mode" id="mode">
    <option value="manual">Manual Lat/Lng</option>
    <option value="ward">By Ward</option>
</select><br><br>

<div id="manual">
    Latitude: <input type="text" name="lat"><br>
    Longitude: <input type="text" name="lng"><br>
</div>

<div id="ward" style="display:none">
    City:
    <input type="hidden" name="city" id="city"><br>

    Ward:
    <select name="ward_no">
        @foreach($wards as $ward)
            <select name="ward_no" id="ward_no">
                @foreach($wards as $ward)
                    <option value="{{ $ward->ward_no }}"
                            data-city="{{ $ward->city }}">
                        {{ $ward->city }} - Ward {{ $ward->ward_no }} ({{ $ward->ward_name }})
                    </option>
                @endforeach
            </select>

        @endforeach
    </select>
</div>

<br>
<button type="submit">Save</button>
</form>

<script>
document.getElementById('mode').addEventListener('change', function () {
    document.getElementById('manual').style.display =
        this.value === 'manual' ? 'block' : 'none';

    document.getElementById('ward').style.display =
        this.value === 'ward' ? 'block' : 'none';
});
// <script>
document.getElementById('ward_no').addEventListener('change', function () {
    const city = this.options[this.selectedIndex].dataset.city;
    document.getElementById('city').value = city;
});


</script>
