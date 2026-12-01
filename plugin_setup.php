<div id="global" class="settings">
<?
PrintSettingGroup("SMPTETimeCodeInput", "", "", 1, "fpp-smpte");
?>
</div>

<div class="settings" style="margin-top: 1em;">
    <h3>SMPTE Live Status</h3>
    <div style="display:flex; align-items:center; gap:0.5em; margin-bottom:0.5em;">
        <span id="smpteRxDot" style="display:inline-block; width:0.8em; height:0.8em; border-radius:50%; background:#777;"></span>
        <span id="smpteRxText">Status unavailable</span>
    </div>
    <div>Incoming LTC: <span id="smpteLtcTime">--:--:--:--</span></div>
    <div>FPP playlist: <span id="smptePlaylist">—</span></div>
    <div>FPP sequence: <span id="smpteSequence">—</span></div>
    <div>Current item position: <span id="smpteItemPosition">--:--.---</span></div>
    <div>Playlist position: <span id="smptePlaylistPosition">--:--.---</span></div>
</div>

<script>
(function() {
    function pad(value, width) {
        value = String(value == null ? 0 : value);
        while (value.length < width) value = "0" + value;
        return value;
    }

    function formatMS(value) {
        if (value == null || value < 0) return "--:--.---";
        value = Math.floor(value);
        var minutes = Math.floor(value / 60000);
        var seconds = Math.floor((value % 60000) / 1000);
        var millis = value % 1000;
        return pad(minutes, 2) + ":" + pad(seconds, 2) + "." + pad(millis, 3);
    }

    function updateStatus() {
        $.get("/api/plugin-apis/SMPTE/status", function(status) {
            if (typeof status === "string") {
                try {
                    status = JSON.parse(status);
                } catch (e) {
                    $("#smpteRxDot").css("background", "#777");
                    $("#smpteRxText").text("Invalid status response");
                    return;
                }
            }
            var ltc = status.ltc || {};
            var fpp = status.fpp || {};
            var receiving = !!status.receiving;
            var dot = receiving ? "#28a745" : (status.inputActive ? "#f0ad4e" : "#777");

            $("#smpteRxDot").css("background", dot);
            $("#smpteRxText").text(receiving ? "Receiving LTC" :
                (status.inputActive ? "Waiting for LTC" : "LTC input inactive"));
            $("#smpteLtcTime").text(
                pad(ltc.hours, 2) + ":" + pad(ltc.minutes, 2) + ":" +
                pad(ltc.seconds, 2) + ":" + pad(ltc.frame, 2));
            $("#smptePlaylist").text(fpp.playlist || "—");
            $("#smpteSequence").text(fpp.sequence || "—");
            $("#smpteItemPosition").text(formatMS(fpp.positionMS));
            $("#smptePlaylistPosition").text(formatMS(fpp.playlistPositionMS));
        }).fail(function() {
            $("#smpteRxDot").css("background", "#777");
            $("#smpteRxText").text("Status unavailable");
        });
    }

    updateStatus();
    window.setInterval(updateStatus, 500);
})();
</script>
