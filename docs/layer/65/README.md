[Overview](../../README.md) / [Layers](../../layers.md) / Layer 65

# Layer 65

Compared with layer 64

* Date : 2017-03-31
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/df6972eeba0960de920ab733f032e3c75ad97def/Telegram/Resources/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 64](../../layer/64/README.md)
* Next : [Layer 66](../../layer/66/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/65/](https://tl.liveproto.dev/layer/65/)

Layer 64 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

## Methods `+8 ~1`

### Added 8

```diff
+ phone.acceptCall#3bd2b4a0 peer:InputPhoneCall g_b:bytes protocol:PhoneCallProtocol = phone.PhoneCall;
+ phone.confirmCall#2efe1722 peer:InputPhoneCall g_a:bytes key_fingerprint:long protocol:PhoneCallProtocol = phone.PhoneCall;
+ phone.discardCall#78d413a6 peer:InputPhoneCall duration:int reason:PhoneCallDiscardReason connection_id:long = Updates;
+ phone.getCallConfig#55451fa9 = DataJSON;
+ phone.receivedCall#17d54f61 peer:InputPhoneCall = Bool;
+ phone.requestCall#5b95b3d4 user_id:InputUser random_id:int g_a_hash:bytes protocol:PhoneCallProtocol = phone.PhoneCall;
+ phone.saveCallDebug#277add7e peer:InputPhoneCall debug:DataJSON = Bool;
+ phone.setCallRating#1c536a34 peer:InputPhoneCall rating:int comment:string = Updates;
```

[`phone.acceptCall`](../../method/phone.acceptCall/README.md) , [`phone.confirmCall`](../../method/phone.confirmCall/README.md) , [`phone.discardCall`](../../method/phone.discardCall/README.md) , [`phone.getCallConfig`](../../method/phone.getCallConfig/README.md) , [`phone.receivedCall`](../../method/phone.receivedCall/README.md) , [`phone.requestCall`](../../method/phone.requestCall/README.md) , [`phone.saveCallDebug`](../../method/phone.saveCallDebug/README.md) , [`phone.setCallRating`](../../method/phone.setCallRating/README.md)

### Changed 1

```diff
- help.getAppChangelog#b921197a = help.AppChangelog;
+ help.getAppChangelog#9010ef6f prev_app_version:string = Updates;
```

## Constructors `+13 -2`

### Added 13

```diff
+ inputMessagesFilterPhoneCalls#80c99768 flags:# missed:flags.0?true = MessagesFilter;
+ inputPhoneCall#1e36fded id:long access_hash:long = InputPhoneCall;
+ messageActionPhoneCall#80e11a7f flags:# video:flags.2?true call_id:long reason:flags.0?PhoneCallDiscardReason duration:flags.1?int = MessageAction;
+ phone.phoneCall#ec82e140 phone_call:PhoneCall users:Vector<User> = phone.PhoneCall;
+ phoneCall#ffe6ab67 id:long access_hash:long date:int admin_id:int participant_id:int g_a_or_b:bytes key_fingerprint:long protocol:PhoneCallProtocol connection:PhoneConnection alternative_connections:Vector<PhoneConnection> start_date:int = PhoneCall;
+ phoneCallAccepted#6d003d3f id:long access_hash:long date:int admin_id:int participant_id:int g_b:bytes protocol:PhoneCallProtocol = PhoneCall;
+ phoneCallDiscarded#50ca4de1 flags:# need_rating:flags.2?true need_debug:flags.3?true id:long reason:flags.0?PhoneCallDiscardReason duration:flags.1?int = PhoneCall;
+ phoneCallEmpty#5366c915 id:long = PhoneCall;
+ phoneCallProtocol#a2bb35cb flags:# udp_p2p:flags.0?true udp_reflector:flags.1?true min_layer:int max_layer:int = PhoneCallProtocol;
+ phoneCallRequested#83761ce4 id:long access_hash:long date:int admin_id:int participant_id:int g_a_hash:bytes protocol:PhoneCallProtocol = PhoneCall;
+ phoneCallWaiting#1b8f4ad1 flags:# id:long access_hash:long date:int admin_id:int participant_id:int protocol:PhoneCallProtocol receive_date:flags.0?int = PhoneCall;
+ phoneConnection#9d4c17c0 id:long ip:string ipv6:string port:int peer_tag:bytes = PhoneConnection;
+ updatePhoneCall#ab0f6b1e phone_call:PhoneCall = Update;
```

[`inputMessagesFilterPhoneCalls`](../../constructor/inputMessagesFilterPhoneCalls/README.md) , [`inputPhoneCall`](../../constructor/inputPhoneCall/README.md) , [`messageActionPhoneCall`](../../constructor/messageActionPhoneCall/README.md) , [`phone.phoneCall`](../../constructor/phone.phoneCall/README.md) , [`phoneCall`](../../constructor/phoneCall/README.md) , [`phoneCallAccepted`](../../constructor/phoneCallAccepted/README.md) , [`phoneCallDiscarded`](../../constructor/phoneCallDiscarded/README.md) , [`phoneCallEmpty`](../../constructor/phoneCallEmpty/README.md) , [`phoneCallProtocol`](../../constructor/phoneCallProtocol/README.md) , [`phoneCallRequested`](../../constructor/phoneCallRequested/README.md) , [`phoneCallWaiting`](../../constructor/phoneCallWaiting/README.md) , [`phoneConnection`](../../constructor/phoneConnection/README.md) , [`updatePhoneCall`](../../constructor/updatePhoneCall/README.md)

### Removed 2

```diff
- help.appChangelog#2a137e7c message:string media:MessageMedia entities:Vector<MessageEntity> = help.AppChangelog;
- help.appChangelogEmpty#af7e0394 = help.AppChangelog;
```

## Types `+5 -1`

### Added 5

[`InputPhoneCall`](../../type/InputPhoneCall/README.md) , [`phone.PhoneCall`](../../type/phone.PhoneCall/README.md) , [`PhoneCall`](../../type/PhoneCall/README.md) , [`PhoneCallProtocol`](../../type/PhoneCallProtocol/README.md) , [`PhoneConnection`](../../type/PhoneConnection/README.md)

### Removed 1

`help.AppChangelog`
