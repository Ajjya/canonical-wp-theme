document.addEventListener('DOMContentLoaded', function () {
  function News() {
    this.newsPageListSelector = '#newsPageList';
    this.deskLeftNewsSelector = '#deskLeftNews';
    this.deskRightNewsSelector = '#deskRightNews';
    this.mobileNewsSelector = '#mobileNews';
    this.loadMoreNewsSelector = '#loadMoreNews';
    this.newsItemsSelector = '.news-item';
    
    this.action = 'loadmore_news';
    this.take = 8;
    this.skip = 0;
    this.total;

    this.init = function () {
      const self = this;
      self.newsPageList = document.querySelector(self.newsPageListSelector);
      self.deskLeftNews = document.querySelector(self.deskLeftNewsSelector);
      self.deskRightNews = document.querySelector(self.deskRightNewsSelector);
      self.mobileNews = document.querySelector(self.mobileNewsSelector);
      self.loadMoreNews = document.querySelector(self.loadMoreNewsSelector);
      self.newsItems = document.querySelectorAll(self.newsItemsSelector);

      if (self.newsPageListSelector) {
        self.loadPosts();
    
          self.loadMoreNews.addEventListener('click', function handleClick(event) {
            event.preventDefault();
            self.loadPosts();
          });
    
      } else {
        return false;
      }
    };

    this.init();
  }

  News.prototype.loadPosts = function () {
    const self = this;

    var ajaxData = new FormData();
    self.skip = self.mobileNews.querySelectorAll(self.newsItemsSelector).length;

    ajaxData.append('take', self.take);
    ajaxData.append('skip', self.skip);
    ajaxData.append('action', self.action);
    ajaxData.append('nonce_code', pvrAjax.nonce);

    var ajax = new XMLHttpRequest();
    ajax.upload.addEventListener('progress', function (event) {  self.__progressHandler(event, self); }, false  );
    ajax.addEventListener( 'load', function (event) { self.__completeHandler(event, self); }, false );
    ajax.addEventListener('error', self.__errorHandler, false);
    ajax.addEventListener('abort', self.__abortHandler, false);
    ajax.open('POST', pvrAjax.url, true);
    window.load.showLoader();
    ajax.send(ajaxData);
  };

  News.prototype.__progressHandler = function (event, self) {};
  News.prototype.__completeHandler = function (event, self) {
    window.load.hideLoader();

    var data = JSON.parse(event.target.responseText);

    if (data && data.status === 'success') {
      self.total = data.total;
      if(data.html.length){
        for (var i = 0; i < data.html.length; i++) {
          const news_item = data.html[i];
          self.mobileNews.innerHTML += news_item;
          if(i%2 === 0){
            self.deskLeftNews.innerHTML += news_item;
          }else{
            self.deskRightNews.innerHTML += news_item;
          }
        }

      }
      
      if (self.skip + data.html.length >= self.total) {
        self.loadMoreNews.style.display = 'none';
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
  if(document.querySelector('#newsPageList')){
   new News();
  }

});
