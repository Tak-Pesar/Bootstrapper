[Overview](../../README.md) / [Layers](../../layers.md) / Layer 118

# Layer 118

Compared with layer 117

* Date : 2020-09-29
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/49c230b8982b8405bf032c57518c4de88166e832/Telegram/Resources/tl/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 117](../../layer/117/README.md)
* Next : [Layer 119](../../layer/119/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/118/](https://tl.liveproto.dev/layer/118/)

## Methods `+1 ~3`

### Added 1

```diff
+ help.getCountriesList#735787a8 lang_code:string hash:int = help.CountriesList;
```

[`help.getCountriesList`](../../method/help.getCountriesList/README.md)

### Changed 3

```diff
- messages.getBotCallbackAnswer#810a9fec flags:# game:flags.1?true peer:InputPeer msg_id:int data:flags.0?bytes = messages.BotCallbackAnswer;
+ messages.getBotCallbackAnswer#9342ca07 flags:# game:flags.1?true peer:InputPeer msg_id:int data:flags.0?bytes password:flags.2?InputCheckPasswordSRP = messages.BotCallbackAnswer;
- messages.sendEncrypted#a9776773 peer:InputEncryptedChat random_id:long data:bytes = messages.SentEncryptedMessage;
+ messages.sendEncrypted#44fa7a15 flags:# silent:flags.0?true peer:InputEncryptedChat random_id:long data:bytes = messages.SentEncryptedMessage;
- messages.sendEncryptedFile#9a901b66 peer:InputEncryptedChat random_id:long data:bytes file:InputEncryptedFile = messages.SentEncryptedMessage;
+ messages.sendEncryptedFile#5559481d flags:# silent:flags.0?true peer:InputEncryptedChat random_id:long data:bytes file:InputEncryptedFile = messages.SentEncryptedMessage;
```

[`messages.getBotCallbackAnswer`](../../method/messages.getBotCallbackAnswer/README.md) , [`messages.sendEncrypted`](../../method/messages.sendEncrypted/README.md) , [`messages.sendEncryptedFile`](../../method/messages.sendEncryptedFile/README.md)

## Constructors `+4 ~1`

### Added 4

```diff
+ help.countriesList#87d0759e countries:Vector<help.Country> hash:int = help.CountriesList;
+ help.countriesListNotModified#93cc1f32 = help.CountriesList;
+ help.country#c3878e23 flags:# hidden:flags.0?true iso2:string default_name:string name:flags.1?string country_codes:Vector<help.CountryCode> = help.Country;
+ help.countryCode#4203c5ef flags:# country_code:string prefixes:flags.0?Vector<string> patterns:flags.1?Vector<string> = help.CountryCode;
```

[`help.countriesList`](../../constructor/help.countriesList/README.md) , [`help.countriesListNotModified`](../../constructor/help.countriesListNotModified/README.md) , [`help.country`](../../constructor/help.country/README.md) , [`help.countryCode`](../../constructor/help.countryCode/README.md)

### Changed 1

```diff
- keyboardButtonCallback#683a5e46 text:string data:bytes = KeyboardButton;
+ keyboardButtonCallback#35bbdb6b flags:# requires_password:flags.0?true text:string data:bytes = KeyboardButton;
```

## Types `+3`

### Added 3

[`help.CountriesList`](../../type/help.CountriesList/README.md) , [`help.Country`](../../type/help.Country/README.md) , [`help.CountryCode`](../../type/help.CountryCode/README.md)
