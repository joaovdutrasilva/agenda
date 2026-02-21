function elementSupportsAttribute(element, attribute) {
    var test = document.createElement(element);
    if (attribute in test) {
      return true;
    } else {
      return false;
    }
  };

  if (!elementSupportsAttribute('textarea', 'placeholder')) {
    // Fallback for browsers that don't support HTML5 placeholder attribute
    $("#example-three")
      .data("originalText", $("#example-three").text())
      .css("color", "#999")
      .focus(function() {
          var $el = $(this);
          if (this.value == $el.data("originalText")) {
            this.value = "";
          }
      })
      .blur(function() {
        if (this.value == "") {
            this.value = $(this).data("originalText");
        }
      });
  } else {
    // Browser does support HTML5 placeholder attribute, so use it.
    $("#example-three")
      .attr("placeholder", $("#example-three").text())
      .text("");
      
  }

  $('textarea').autoResize();
  