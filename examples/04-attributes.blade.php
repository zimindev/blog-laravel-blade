<a @class(['link', 'is-active' => request()->routeIs('posts.*')])>Blog</a>
<input type="checkbox" name="news" @checked(old('news'))>
<option value="uk" @selected($language === 'uk')>Українська</option>
<button @disabled($errors->isNotEmpty())>Save</button>
