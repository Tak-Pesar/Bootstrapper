[Overview](../../README.md) / [Layers](../../layers.md) / Layer 5

# Layer 5

Compared with layer 4

* Source : [DrKLO/Telegram](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/5.json)
* Files : `5.json`
* Previous : [Layer 4](../../layer/4/README.md)
* Next : [Layer 6](../../layer/6/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/5/](https://tl.liveproto.dev/layer/5/)

## Methods `+1 ~2`

### Added 1

```diff
+ invokeWithLayer5#417a57ae {X:Type} query:!X = X;
```

### Changed 2

```diff
- account.registerDevice#a28557ac token_type:int token:string device_model:string system_version:string app_version:string app_sandbox:Bool = Bool;
+ account.registerDevice#446c712c token_type:int token:string device_model:string system_version:string app_version:string app_sandbox:Bool lang_code:string = Bool;
- auth.sendCode#d16ff372 phone_number:string sms_type:int api_id:int api_hash:string = auth.SentCode;
+ auth.sendCode#768d5f4d phone_number:string sms_type:int api_id:int api_hash:string lang_code:string = auth.SentCode;
```

[`account.registerDevice`](../../method/account.registerDevice/README.md) , [`auth.sendCode`](../../method/auth.sendCode/README.md)
