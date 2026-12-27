[Overview](../../README.md) / [Layers](../../layers.md) / Layer 50

# Layer 50

Compared with layer 49

* Date : 2016-03-14
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/3a8824a9a66dfb6866ad899d315940e6682572d2/Telegram/SourceFiles/mtproto/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 49](../../layer/49/README.md)
* Next : [Layer 51](../../layer/51/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/50/](https://tl.liveproto.dev/layer/50/)

## Methods `+2 ~2 -2`

### Added 2

```diff
+ auth.cancelCode#1f040578 phone_number:string phone_code_hash:string = Bool;
+ auth.resendCode#3ef1a9bf phone_number:string phone_code_hash:string = auth.SentCode;
```

[`auth.cancelCode`](../../method/auth.cancelCode/README.md) , [`auth.resendCode`](../../method/auth.resendCode/README.md)

### Changed 2

```diff
- account.sendChangePhoneCode#a407a8f4 phone_number:string = account.SentChangePhoneCode;
+ account.sendChangePhoneCode#8e57deb flags:# allow_flashcall:flags.0?true phone_number:string current_number:flags.0?Bool = auth.SentCode;
- auth.sendCode#768d5f4d phone_number:string sms_type:int api_id:int api_hash:string lang_code:string = auth.SentCode;
+ auth.sendCode#ccfd70cf flags:# allow_flashcall:flags.0?true phone_number:string current_number:flags.0?Bool api_id:int api_hash:string lang_code:string = auth.SentCode;
```

[`account.sendChangePhoneCode`](../../method/account.sendChangePhoneCode/README.md) , [`auth.sendCode`](../../method/auth.sendCode/README.md)

### Removed 2

```diff
- auth.sendCall#3c51564 phone_number:string phone_code_hash:string = Bool;
- auth.sendSms#da9f3e8 phone_number:string phone_code_hash:string = Bool;
```

## Constructors `+7 ~1 -2`

### Added 7

```diff
+ auth.codeTypeCall#741cd3e3 = auth.CodeType;
+ auth.codeTypeFlashCall#226ccefb = auth.CodeType;
+ auth.codeTypeSms#72a3158c = auth.CodeType;
+ auth.sentCodeTypeApp#3dbb5986 length:int = auth.SentCodeType;
+ auth.sentCodeTypeCall#5353e5a7 length:int = auth.SentCodeType;
+ auth.sentCodeTypeFlashCall#ab03c6d9 pattern:string = auth.SentCodeType;
+ auth.sentCodeTypeSms#c000bba2 length:int = auth.SentCodeType;
```

[`auth.codeTypeCall`](../../constructor/auth.codeTypeCall/README.md) , [`auth.codeTypeFlashCall`](../../constructor/auth.codeTypeFlashCall/README.md) , [`auth.codeTypeSms`](../../constructor/auth.codeTypeSms/README.md) , [`auth.sentCodeTypeApp`](../../constructor/auth.sentCodeTypeApp/README.md) , [`auth.sentCodeTypeCall`](../../constructor/auth.sentCodeTypeCall/README.md) , [`auth.sentCodeTypeFlashCall`](../../constructor/auth.sentCodeTypeFlashCall/README.md) , [`auth.sentCodeTypeSms`](../../constructor/auth.sentCodeTypeSms/README.md)

### Changed 1

```diff
- auth.sentCode#efed51d9 phone_registered:Bool phone_code_hash:string send_call_timeout:int is_password:Bool = auth.SentCode;
+ auth.sentCode#5e002502 flags:# phone_registered:flags.0?true type:auth.SentCodeType phone_code_hash:string next_type:flags.1?auth.CodeType timeout:flags.2?int = auth.SentCode;
```

[`auth.sentCode`](../../constructor/auth.sentCode/README.md)

### Removed 2

```diff
- account.sentChangePhoneCode#a4f58c4c phone_code_hash:string send_call_timeout:int = account.SentChangePhoneCode;
- auth.sentAppCode#e325edcf phone_registered:Bool phone_code_hash:string send_call_timeout:int is_password:Bool = auth.SentCode;
```

## Types `+2 -1`

### Added 2

[`auth.CodeType`](../../type/auth.CodeType/README.md) , [`auth.SentCodeType`](../../type/auth.SentCodeType/README.md)

### Removed 1

`account.SentChangePhoneCode`
