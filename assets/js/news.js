document.addEventListener("DOMContentLoaded", function () {
  function News() {
    // filter
    this.customSelectSelector = ".custom-select";
    this.selectBtnSelector = ".select-button";
    this.containerSelector = ".search_form_bottom";
    this.newsFormSelector = "#searchform";
    this.searchFieldSelector = "#s";
    this.selectedValueSelector = ".selected-value";
    this.optionsListSelector = ".select-dropdown li";
    this.filterListSelector = ".select-dropdown";
    // load more
    this.selfLoadButton = "#load_news_btn";
    this.newsListSelector = ".news_list";
    this.action = "loadmore_news";
    this.firstTake = 13;
    this.take = 12;
    this.skip = 0;
    this.update_list = true;
    this.cat = "";
    this.tag = "";

    this.init = function () {
      const self = this;
      // filter
      self.customSelect = document.querySelector(self.customSelectSelector);
      self.selectBtns = document.querySelectorAll(self.selectBtnSelector);
      self.container = document.querySelector(self.containerSelector);
      self.selectedValue = document.querySelector(self.selectedValueSelector);
      self.optionsList = document.querySelectorAll(self.optionsListSelector);
      self.filterList = document.querySelector(self.filterListSelector);
      self.newsForm = document.querySelector(self.newsFormSelector);
      self.searchField = document.querySelector(self.searchFieldSelector);
      // load more
      self.newsList = document.querySelector(self.newsListSelector);
      self.loadButton = document.querySelector(self.selfLoadButton);
      self.currentElement = null;

      const queryString = window.location.search;
      if (queryString) {
        const urlParams = new URLSearchParams(queryString);
        self.cat = urlParams.get("cat");
        if (self.cat) {
          const option = document.querySelector("#" + self.cat).parentElement;
          self.manageTabs(option);
          self.filterPosts();
        }
      }

      if (window.currentTagSlug) {
        self.tag = window.currentTagSlug;
      }

      if (self.newsForm) {
        self.newsForm.addEventListener("submit", function handleClick(event) {
          event.preventDefault();
        });
      } else {
        return false;
      }

      if (self.loadButton) {
        self.loadButton.addEventListener("click", function handleClick(event) {
          event.preventDefault();

          self.currentElement = event.target;
          self.loadPosts();
        });
      } else {
        // return false;
      }
      if (self.selectBtns) {
        self.selectBtns.forEach((selectBtn) => {
          selectBtn.addEventListener("click", (e) => {
            if (e.type === "click" && e.clientX !== 0 && e.clientY !== 0) {
              selectBtn.parentElement.classList.toggle("active");
              selectBtn.setAttribute(
                "aria-expanded",
                selectBtn.getAttribute("aria-expanded") === "true"
                  ? "false"
                  : "true"
              );
            }
          });
        });
      }
      if (self.searchField) {
        self.searchField.addEventListener("input", function handlerTyping(e) {
          self.filterPosts();
        });
      }

      self.optionsList.forEach((option) => {
        option.addEventListener("click", function handler(e) {
          e.preventDefault();
          e.stopPropagation();
          // Click Events
          if (e.type === "click" && e.clientX !== 0 && e.clientY !== 0) {
            self.manageTabs(this);
            self.filterPosts();
          }
        });
      });
    };

    this.init();
  }
  News.prototype.manageTabs = function (option) {
    const self = this;
    const customSelectParent = option.closest(".custom-select");

    const optionParent = option.parentElement.parentElement.parentElement;

    const active_class = option.classList[0];
    const activeList = document.querySelector("#" + active_class);

    if (optionParent === self.newsForm) {
      option.querySelector("input").removeAttribute("checked");
      activeList.appendChild(option);
      if (self.cat) {
        self.resetCatUrl();
      }
    } else {
      const active_filter_option = self.container.querySelector(
        "." + active_class
      );
      if (active_filter_option) {
        active_filter_option.querySelector("input").removeAttribute("checked");
        activeList.appendChild(active_filter_option);
      }
      option.querySelector("input").setAttribute("checked", "checked");
      self.container.appendChild(option);
      customSelectParent.classList.remove("active");
    }
  };

  News.prototype.filterPosts = function () {
    const self = this;
    self.update_list = true;
    self.skip = 0;
    const ajaxData = new FormData(self.newsForm);
    ajaxData.append("take", self.firstTake);
    ajaxData.append("skip", self.skip);
    ajaxData.append("nonce_code", pvrAjax.nonce);
    ajaxData.append("action", self.action);
    if (self.tag) {
      ajaxData.append("tag", self.tag);
    }

    self.sendForm(ajaxData);
  };
  News.prototype.resetCatUrl = function () {
    const url = new URL(location);
    url.searchParams.delete("cat");
    history.replaceState(null, null, url);
  };

  News.prototype.loadPosts = function () {
    const self = this;
    self.update_list = false;

    const ajaxData = new FormData(self.newsForm);
    self.skip = document.querySelectorAll(".blog_item").length;

    ajaxData.append("take", self.take);
    ajaxData.append("skip", self.skip);
    ajaxData.append("action", self.action);
    ajaxData.append("nonce_code", pvrAjax.nonce);
    if (self.tag) {
      ajaxData.append("tag", self.tag);
    }

    self.sendForm(ajaxData);
  };
  News.prototype.sendForm = function (ajaxData) {
    const self = this;
    var ajax = new XMLHttpRequest();
    ajax.upload.addEventListener(
      "progress",
      function (event) {
        self.__progressHandler(event, self);
      },
      false
    );
    ajax.addEventListener(
      "load",
      function (event) {
        self.__completeHandler(event, self);
      },
      false
    );
    ajax.addEventListener("error", self.__errorHandler, false);
    ajax.addEventListener("abort", self.__abortHandler, false);
    ajax.open("POST", pvrAjax.url, true);
    showLoader();
    ajax.send(ajaxData);
  };

  News.prototype.__progressHandler = function (event, self) {};
  News.prototype.__completeHandler = function (event, self) {
    hideLoader();

    var data = JSON.parse(event.target.responseText);
    if (data && data.status === "success") {
      if (self.update_list) {
        if (data.html && data.html.trim() !== "") {
          self.newsList.innerHTML = data.html;
        } else {
          self.newsList.innerHTML =
            '<div class="grey_bg pos_rel no-post-msg" ><h4>Coming soon</h4></div>';
        }
      } else {
        self.newsList.innerHTML += data.html;
      }
      if (self.loadButton) {
        if (data.show_btn === false) {
          self.loadButton.style.display = "none";
        } else {
          self.loadButton.style.display = "block";
        }
      }
    } else {
      showSomethingWrongPopup();
    }
  };

  News.prototype.__errorHandler = function (event) {
    showSomethingWrongPopup();
  };

  News.prototype.__abortHandler = function (event) {
    showSomethingWrongPopup();
  };

  new News();
});
