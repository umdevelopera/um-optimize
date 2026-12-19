(function() {
  let $colorsTable = document.querySelector(".um-colors-table");
  if (null !== $colorsTable) {
    $colorsTable.addEventListener("click", function(e) {
      const target = e.target;
      const $a = "A" === target.tagName ? target : target.closest("a");
      if (null !== $a && $a.matches("a[data-confirm]")) {
        let message = target.getAttribute("data-confirm");
        if (null !== message && confirm(message)) {
          if (null !== $a.parentElement && $a.parentElement.matches(".apply,.delete")) {
            let tr = $a.closest("tr");
            if (null !== tr) {
              tr.style.opacity = "0.6";
              tr.style.pointerEvents = "none";
            }
          }
        } else {
          return false;
        }
      }
    });
  }
  if ("undefined" !== window["um_color_add"]) {
    const $btn = window["um_color_add"];
    const $block = document.querySelector(".upload-um-color-scheme");
    if (null !== $block) {
      $btn.addEventListener("click", function() {
        $block.style.display = $block.checkVisibility() ? "none" : "block";
      });
    }
  }
  if ("undefined" !== document.forms["um_color_import"]) {
    const $form = document.forms["um_color_import"];
    const $btn = $form.querySelector("#um_color_import");
    const $input = $form.querySelector("#colorsjson");
    $form.addEventListener("submit", function() {
      if (null !== $btn) {
        $btn.setAttribute("disabled", "disabled");
        $form.style.opacity = "0.6";
      }
    });
    $input && $input.addEventListener("change", function() {
      if (null !== $btn) {
        $btn.disabled = !$input.value;
      }
    });
  }
})();
