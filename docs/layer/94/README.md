[Overview](../../README.md) / [Layers](../../layers.md) / Layer 94

# Layer 94

Compared with layer 93

* Source : [DrKLO/Telegram](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/94.json)
* Files : `94.json`
* Previous : [Layer 93](../../layer/93/README.md)
* Next : [Layer 95](../../layer/95/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/94/](https://tl.liveproto.dev/layer/94/)

Layer 94 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

## Methods `~4`

### Changed 4

```diff
- account.sendChangePhoneCode#8e57deb flags:# allow_flashcall:flags.0?true phone_number:string current_number:flags.0?Bool = auth.SentCode;
+ account.sendChangePhoneCode#82574ae5 phone_number:string settings:CodeSettings = auth.SentCode;
- account.sendConfirmPhoneCode#1516d7bd flags:# allow_flashcall:flags.0?true hash:string current_number:flags.0?Bool = auth.SentCode;
+ account.sendConfirmPhoneCode#1b3faa88 hash:string settings:CodeSettings = auth.SentCode;
- account.sendVerifyPhoneCode#823380b4 flags:# allow_flashcall:flags.0?true phone_number:string current_number:flags.0?Bool = auth.SentCode;
+ account.sendVerifyPhoneCode#a5a35695 phone_number:string settings:CodeSettings = auth.SentCode;
- auth.sendCode#86aef0ec flags:# allow_flashcall:flags.0?true phone_number:string current_number:flags.0?Bool api_id:int api_hash:string = auth.SentCode;
+ auth.sendCode#a677244f phone_number:string api_id:int api_hash:string settings:CodeSettings = auth.SentCode;
```

[`account.sendChangePhoneCode`](../../method/account.sendChangePhoneCode/README.md) , [`account.sendConfirmPhoneCode`](../../method/account.sendConfirmPhoneCode/README.md) , [`account.sendVerifyPhoneCode`](../../method/account.sendVerifyPhoneCode/README.md) , [`auth.sendCode`](../../method/auth.sendCode/README.md)

## Constructors `+1`

### Added 1

```diff
+ codeSettings#302f59f3 flags:# allow_flashcall:flags.0?true current_number:flags.1?true app_hash_persistent:flags.2?true app_hash:flags.3?string = CodeSettings;
```

[`codeSettings`](../../constructor/codeSettings/README.md)

## Types `+1`

### Added 1

[`CodeSettings`](../../type/CodeSettings/README.md)
