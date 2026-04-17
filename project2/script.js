 document.addEventListener("DOMContentLoaded", () => {
        const daySelect = document.getElementById("day");
        const monthSelect = document.getElementById("month");
        const yearSelect = document.getElementById("year");
        const countrySelect = document.getElementById("country");
        const form = document.getElementById("registration-form");
        const message = document.getElementById("form-message");

        for (let m = 0; m < 12; m++) {
          const date = new Date(2000, m);
          const opt = document.createElement("option");
          opt.value = m + 1;
          opt.textContent = date.toLocaleString("default", { month: "long" });
          monthSelect.appendChild(opt);
        }

        const currentYear = new Date().getFullYear();
        for (let y = currentYear; y >= 1900; y--) {
          const opt = document.createElement("option");
          opt.value = y;
          opt.textContent = y;
          yearSelect.appendChild(opt);
        }

        function loadDays() {
          const month = monthSelect.value;
          const year = yearSelect.value;
          daySelect.innerHTML = "<option value=''>Day</option>";
          if (!month || !year) return;
          const daysInMonth = new Date(year, month, 0).getDate();
          for (let d = 1; d <= daysInMonth; d++) {
            const opt = document.createElement("option");
            opt.value = d;
            opt.textContent = d;
            daySelect.appendChild(opt);
          }
        }

        monthSelect.addEventListener("change", loadDays);
        yearSelect.addEventListener("change", loadDays);

        countrySelect.innerHTML = "<option value=''>Loading countries...</option>";
        fetch("https://restcountries.com/v3.1/all?fields=name")
          .then((res) => res.json())
          .then((data) => {
            const countries = data
              .map((c) => c.name?.common)
              .filter(Boolean)
              .sort((a, b) => a.localeCompare(b));
            countrySelect.innerHTML = "<option value=''>Country</option>";
            countries.forEach((country) => {
              const option = document.createElement("option");
              option.value = country;
              option.textContent = country;
              countrySelect.appendChild(option);
            });
          })
          .catch(() => {
            countrySelect.innerHTML = "<option value=''>Failed to load countries</option>";
          });

        form.addEventListener("submit", (event) => {
          message.textContent = "";
          message.style.color = "";

          const fname = document.getElementById("fname").value.trim();
          const lname = document.getElementById("lname").value.trim();
          const email = document.getElementById("email").value.trim();
          const phone = document.getElementById("phone").value.trim();
          const country = countrySelect.value;
          const day = daySelect.value;
          const month = monthSelect.value;
          const year = yearSelect.value;

          const errors = [];
          if (!fname) errors.push("First name is required.");
          if (!lname) errors.push("Last name is required.");
          if (!day || !month || !year) errors.push("Complete date of birth.");
          if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) errors.push("Valid email is required.");
          if (!phone) errors.push("Phone number is required.");
          if (!country) errors.push("Country is required.");

          if (errors.length) {
            event.preventDefault();
            message.style.color = "#b72b21";
            message.textContent = errors.join(" ");
            return;
          }

          // allow form submission to server-side PHP
        });
      });
    