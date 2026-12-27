[Overview](../../README.md) / [Layers](../../layers.md) / Layer 156

# Layer 156

Compared with layer 155

* Date : 2023-03-18
* Source : [tdlib/td](https://raw.githubusercontent.com/tdlib/td/200b334f49ce8452707f92818de2c30a2b30a975/td/generate/scheme/telegram_api.tl)
* Files : `telegram_api.tl` , `mtproto_api.tl`
* Previous : [Layer 155](../../layer/155/README.md)
* Next : [Layer 157](../../layer/157/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/156/](https://tl.liveproto.dev/layer/156/)

The previous layer was archived from another official client , so a few of these differences belong to the client and not to the layer : telegramdesktop/tdesktop , tdlib/td

## Methods `+1`

### Added 1

```diff
+ auth.resetLoginEmail#7e960193 phone_number:string phone_code_hash:string = auth.SentCode;
```

[`auth.resetLoginEmail`](../../method/auth.resetLoginEmail/README.md)

## Constructors `~1 -1`

### Changed 1

```diff
- auth.sentCodeTypeEmailCode#5a159841 flags:# apple_signin_allowed:flags.0?true google_signin_allowed:flags.1?true email_pattern:string length:int next_phone_login_date:flags.2?int = auth.SentCodeType;
+ auth.sentCodeTypeEmailCode#f450f59b flags:# apple_signin_allowed:flags.0?true google_signin_allowed:flags.1?true email_pattern:string length:int reset_available_period:flags.3?int reset_pending_date:flags.4?int = auth.SentCodeType;
```

[`auth.sentCodeTypeEmailCode`](../../constructor/auth.sentCodeTypeEmailCode/README.md)

### Removed 1

```diff
- null#56730bcc = Null;
```

[`null`](../../constructor/null/README.md)

## Types `-1`

### Removed 1

[`Null`](../../type/Null/README.md)
