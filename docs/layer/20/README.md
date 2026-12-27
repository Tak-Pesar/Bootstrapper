[Overview](../../README.md) / [Layers](../../layers.md) / Layer 20

# Layer 20

Compared with layer 19

* Date : 2014-12-03
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/27de201bda4457860fd922f4213c7b340bad05c4/Telegram/SourceFiles/mtproto/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 19](../../layer/19/README.md)
* Next : [Layer 21](../../layer/21/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/20/](https://tl.liveproto.dev/layer/20/)

## Methods `+3`

### Added 3

```diff
+ account.changePhone#70c32edb phone_number:string phone_code_hash:string phone_code:string = User;
+ account.sendChangePhoneCode#a407a8f4 phone_number:string = account.SentChangePhoneCode;
+ contacts.resolveUsername#bf0131c username:string = User;
```

[`account.changePhone`](../../method/account.changePhone/README.md) , [`account.sendChangePhoneCode`](../../method/account.sendChangePhoneCode/README.md) , [`contacts.resolveUsername`](../../method/contacts.resolveUsername/README.md)

## Constructors `+2`

### Added 2

```diff
+ account.sentChangePhoneCode#a4f58c4c phone_code_hash:string send_call_timeout:int = account.SentChangePhoneCode;
+ updateUserPhone#12b9417b user_id:int phone:string = Update;
```

[`updateUserPhone`](../../constructor/updateUserPhone/README.md)

## Types `+1`

### Added 1

`account.SentChangePhoneCode`
