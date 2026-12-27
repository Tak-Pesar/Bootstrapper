[Overview](../../README.md) / [Layers](../../layers.md) / Layer 81

# Layer 81

Compared with layer 80

* Date : 2018-06-24
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/54cab2c5a502c9ea3171cfe029c2bcba5628e995/Telegram/Resources/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 80](../../layer/80/README.md)
* Next : [Layer 82](../../layer/82/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/81/](https://tl.liveproto.dev/layer/81/)

## Methods `+7 -1`

### Added 7

```diff
+ account.finishTakeoutSession#1d2652ee flags:# success:flags.0?true = Bool;
+ account.initTakeoutSession#f05b4804 flags:# contacts:flags.0?true message_users:flags.1?true message_chats:flags.2?true message_megagroups:flags.3?true message_channels:flags.4?true files:flags.5?true file_max_size:flags.5?int = account.Takeout;
+ channels.getLeftChannels#8341ecc0 offset:int = messages.Chats;
+ contacts.getSaved#82f1e39f = Vector<SavedContact>;
+ invokeWithMessagesRange#365275f2 {X:Type} range:MessageRange query:!X = X;
+ invokeWithTakeout#aca9fd2e {X:Type} takeout_id:long query:!X = X;
+ messages.getSplitRanges#1cff7e08 = Vector<MessageRange>;
```

[`account.finishTakeoutSession`](../../method/account.finishTakeoutSession/README.md) , [`account.initTakeoutSession`](../../method/account.initTakeoutSession/README.md) , [`channels.getLeftChannels`](../../method/channels.getLeftChannels/README.md) , [`contacts.getSaved`](../../method/contacts.getSaved/README.md) , [`invokeWithMessagesRange`](../../method/invokeWithMessagesRange/README.md) , [`invokeWithTakeout`](../../method/invokeWithTakeout/README.md) , [`messages.getSplitRanges`](../../method/messages.getSplitRanges/README.md)

### Removed 1

```diff
- auth.sendInvites#771c1d97 phone_numbers:Vector<string> message:string = Bool;
```

## Constructors `+8 ~2 -2`

### Added 8

```diff
+ account.takeout#4dba4501 id:long = account.Takeout;
+ inputTakeoutFileLocation#29be5899 = InputFileLocation;
+ savedPhoneContact#1142bd56 phone:string first_name:string last_name:string date:int = SavedContact;
+ secureValueErrorFrontSide#be3dfa type:SecureValueType file_hash:bytes text:string = SecureValueError;
+ secureValueErrorReverseSide#868a2aa5 type:SecureValueType file_hash:bytes text:string = SecureValueError;
+ secureValueTypeInternalPassport#99a48f23 = SecureValueType;
+ secureValueTypePassportRegistration#99e3806a = SecureValueType;
+ secureValueTypeTemporaryRegistration#ea02ec33 = SecureValueType;
```

[`account.takeout`](../../constructor/account.takeout/README.md) , [`inputTakeoutFileLocation`](../../constructor/inputTakeoutFileLocation/README.md) , [`savedPhoneContact`](../../constructor/savedPhoneContact/README.md) , [`secureValueErrorFrontSide`](../../constructor/secureValueErrorFrontSide/README.md) , [`secureValueErrorReverseSide`](../../constructor/secureValueErrorReverseSide/README.md) , [`secureValueTypeInternalPassport`](../../constructor/secureValueTypeInternalPassport/README.md) , [`secureValueTypePassportRegistration`](../../constructor/secureValueTypePassportRegistration/README.md) , [`secureValueTypeTemporaryRegistration`](../../constructor/secureValueTypeTemporaryRegistration/README.md)

### Changed 2

```diff
- inputSecureValue#c0da30f0 flags:# type:SecureValueType data:flags.0?SecureData files:flags.1?Vector<InputSecureFile> plain_data:flags.2?SecurePlainData selfie:flags.3?InputSecureFile = InputSecureValue;
+ inputSecureValue#67872e8 flags:# type:SecureValueType data:flags.0?SecureData front_side:flags.1?InputSecureFile reverse_side:flags.2?InputSecureFile selfie:flags.3?InputSecureFile files:flags.4?Vector<InputSecureFile> plain_data:flags.5?SecurePlainData = InputSecureValue;
- secureValue#ec4134c8 flags:# type:SecureValueType data:flags.0?SecureData files:flags.1?Vector<SecureFile> plain_data:flags.2?SecurePlainData selfie:flags.3?SecureFile hash:bytes = SecureValue;
+ secureValue#b4b4b699 flags:# type:SecureValueType data:flags.0?SecureData front_side:flags.1?SecureFile reverse_side:flags.2?SecureFile selfie:flags.3?SecureFile files:flags.4?Vector<SecureFile> plain_data:flags.5?SecurePlainData hash:bytes = SecureValue;
```

[`inputSecureValue`](../../constructor/inputSecureValue/README.md) , [`secureValue`](../../constructor/secureValue/README.md)

### Removed 2

```diff
- inputWebFileGeoMessageLocation#553f32eb peer:InputPeer msg_id:int w:int h:int zoom:int scale:int = InputWebFileLocation;
- inputWebFileGeoPointLocation#66275a62 geo_point:InputGeoPoint w:int h:int zoom:int scale:int = InputWebFileLocation;
```

[`inputWebFileGeoPointLocation`](../../constructor/inputWebFileGeoPointLocation/README.md)

## Types `+2`

### Added 2

[`account.Takeout`](../../type/account.Takeout/README.md) , [`SavedContact`](../../type/SavedContact/README.md)
