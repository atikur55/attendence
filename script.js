const LIMIT = 510; // 8h 30m

function send(action) {
  fetch("save.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ action }),
  })
    .then((res) => res.json())
    .then(render);
}

function timeIn() {
  send("time_in");
}

function timeOut() {
  send("time_out");
}

function render(data) {
  let body = document.getElementById("body");
  body.innerHTML = "";

  let totalMinutes = 0;

  data.forEach((d) => {
    let minutesWorked;

    // 🔴 LIVE TIME CALCULATION
    if (d.time_out) {
      minutesWorked = d.working_minutes;
    } else {
      minutesWorked = Math.round((Date.now() / 1000 - d.time_in) / 60);
    }

    totalMinutes += minutesWorked;

    let h = Math.floor(minutesWorked / 60);
    let m = minutesWorked % 60;

    let cls = minutesWorked >= LIMIT ? "green" : "red";

    body.innerHTML += `
      <tr>
        <td>${d.date}</td>
        <td>${new Date(d.time_in * 1000).toLocaleTimeString()}</td>
        <td>${
          d.time_out ? new Date(d.time_out * 1000).toLocaleTimeString() : "-"
        }</td>
        <td>${h}h ${m}m</td>
        <td class="${cls}">${cls.toUpperCase()}</td>
      </tr>
    `;
  });

  document.getElementById("days").innerText = data.length;

  let avg = data.length ? Math.round(totalMinutes / data.length) : 0;
  document.getElementById("avg").innerText = `${Math.floor(avg / 60)}h ${
    avg % 60
  }m`;
}

// 🔄 Load existing JSON on page load
fetch("attendance.json")
  .then((res) => res.json())
  .then(render);

// 🔁 AUTO REFRESH LIVE TIME EVERY 1 MINUTE
setInterval(() => {
  fetch("attendance.json")
    .then((res) => res.json())
    .then(render);
}, 60000);
