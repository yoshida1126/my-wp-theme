<?php get_header(); ?>
  <main class="main">
    <section class="contact">
      <h1>お問い合わせ</h1>
      <div class="container">
        <p><span class="accent">※</span> お問い合わせの内容によっては、回答までにお時間をいただく場合がございます。</p>
        <p><span class="accent">※</span><a href="https://reborn-nagasaki.kodai-yoshida.dev/privacy-policy/"> プライバシーポリシー</a>の内容に同意してから送信してください。</p>
        <form action="submit" method="post">
          <div>
            <label for="name">お名前</label>
            <p>必須</p>
            <input type="text" id="name" name="name" required>
          </div>
          <div>
            <label for="email">メールアドレス</label>
            <p>必須</p>
            <input type="email" id="email" name="email" required>
          </div>
          <div>
            <label for="tel">電話番号</label>
            <p>任意</p>
            <input type="tel" id="tel" name="tel">
          </div>
          <div>
            <label for="message">内容</label>
            <p>必須</p>
            <textarea id="message" name="message"></textarea>
          </div>
          <button type="submit" class="submit-btn">送信</button>
        </form>
      </div>
    </section>
  </main>
<?php get_footer(); ?>