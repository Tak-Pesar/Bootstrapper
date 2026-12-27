[Overview](../../README.md) / [Layers](../../layers.md) / Layer 62

# Layer 62

Compared with layer 61

* Date : 2017-03-16
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/6ad2cd38ed6bab01a60694d698284088c38ab859/Telegram/Resources/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 61](../../layer/61/README.md)
* Next : [Layer 63](../../layer/63/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/62/](https://tl.liveproto.dev/layer/62/)

## Methods `+2 ~1`

### Added 2

```diff
+ destroy_auth_key#d1435160 = DestroyAuthKeyRes;
+ messages.reportEncryptedSpam#4b0c8c0f peer:InputEncryptedChat = Bool;
```

[`destroy_auth_key`](../../method/destroy_auth_key/README.md) , [`messages.reportEncryptedSpam`](../../method/messages.reportEncryptedSpam/README.md)

### Changed 1

```diff
- messages.deleteMessages#a5f18925 id:Vector<int> = messages.AffectedMessages;
+ messages.deleteMessages#e58e95d2 flags:# revoke:flags.0?true id:Vector<int> = messages.AffectedMessages;
```

[`messages.deleteMessages`](../../method/messages.deleteMessages/README.md)

## Constructors `+5`

### Added 5

```diff
+ destroy_auth_key_fail#ea109b13 = DestroyAuthKeyRes;
+ destroy_auth_key_none#0a9f2259 = DestroyAuthKeyRes;
+ destroy_auth_key_ok#f660e1d4 = DestroyAuthKeyRes;
+ inputMessagesFilterPhoneCalls#80c99768 flags:# missed:flags.0?true = MessagesFilter;
+ messageActionPhoneCall#80e11a7f flags:# call_id:long reason:flags.0?PhoneCallDiscardReason duration:flags.1?int = MessageAction;
```

[`destroy_auth_key_fail`](../../constructor/destroy_auth_key_fail/README.md) , [`destroy_auth_key_none`](../../constructor/destroy_auth_key_none/README.md) , [`destroy_auth_key_ok`](../../constructor/destroy_auth_key_ok/README.md) , [`inputMessagesFilterPhoneCalls`](../../constructor/inputMessagesFilterPhoneCalls/README.md) , [`messageActionPhoneCall`](../../constructor/messageActionPhoneCall/README.md)

## Types `+1`

### Added 1

[`DestroyAuthKeyRes`](../../type/DestroyAuthKeyRes/README.md)
