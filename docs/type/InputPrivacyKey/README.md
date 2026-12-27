[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputPrivacyKey

# InputPrivacyKey

Privacy keys together with privacy rules indicate what can or can't someone do and are specified by a [PrivacyKey](../../type/PrivacyKey/README.md) constructor, and its input counterpart InputPrivacyKey

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputPrivacyKey/](https://tl.liveproto.dev/type/InputPrivacyKey/)
* Telegram docs : [core.telegram.org/type/InputPrivacyKey](https://core.telegram.org/type/InputPrivacyKey)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputPrivacyKeyStatusTimestamp`](../../constructor/inputPrivacyKeyStatusTimestamp/README.md) | `#4f96cb18` | Whether people will be able to see our exact last online timestamp |
| [`inputPrivacyKeyChatInvite`](../../constructor/inputPrivacyKeyChatInvite/README.md) | `#bdfb0426` | Whether people will be able to invite you to chats |
| [`inputPrivacyKeyPhoneCall`](../../constructor/inputPrivacyKeyPhoneCall/README.md) | `#fabadc5f` | Whether you will accept phone calls |
| [`inputPrivacyKeyPhoneP2P`](../../constructor/inputPrivacyKeyPhoneP2P/README.md) | `#db9e70d2` | Whether to allow P2P communication during VoIP calls |
| [`inputPrivacyKeyForwards`](../../constructor/inputPrivacyKeyForwards/README.md) | `#a4dd4c08` | Whether messages forwarded from you will be anonymous |
| [`inputPrivacyKeyProfilePhoto`](../../constructor/inputPrivacyKeyProfilePhoto/README.md) | `#5719bacc` | Whether people will be able to see your profile picture |
| [`inputPrivacyKeyPhoneNumber`](../../constructor/inputPrivacyKeyPhoneNumber/README.md) | `#0352dafa` | Whether people will be able to see your phone number |
| [`inputPrivacyKeyAddedByPhone`](../../constructor/inputPrivacyKeyAddedByPhone/README.md) | `#d1219bdd` | Whether people can add you to their contact list by your phone number |
| [`inputPrivacyKeyVoiceMessages`](../../constructor/inputPrivacyKeyVoiceMessages/README.md) | `#aee69d68` | Whether people can send you voice messages or round videos (Premium users only) |
| [`inputPrivacyKeyAbout`](../../constructor/inputPrivacyKeyAbout/README.md) | `#3823cc40` | Whether people can see your bio |
| [`inputPrivacyKeyBirthday`](../../constructor/inputPrivacyKeyBirthday/README.md) | `#d65a11cc` | Whether the user can see our birthday |
| [`inputPrivacyKeyStarGiftsAutoSave`](../../constructor/inputPrivacyKeyStarGiftsAutoSave/README.md) | `#e1732341` | Whether received gifts will be automatically displayed on our profile |
| [`inputPrivacyKeyNoPaidMessages`](../../constructor/inputPrivacyKeyNoPaidMessages/README.md) | `#bdc597b4` | Who can send you messages without paying, if paid messages are enabled |
| [`inputPrivacyKeySavedMusic`](../../constructor/inputPrivacyKeySavedMusic/README.md) | `#4dbe9226` | Whether the user can see the songs we pinned to our profile |

## Signature

```tl
inputPrivacyKeyStatusTimestamp#4f96cb18 = InputPrivacyKey;
inputPrivacyKeyChatInvite#bdfb0426 = InputPrivacyKey;
inputPrivacyKeyPhoneCall#fabadc5f = InputPrivacyKey;
inputPrivacyKeyPhoneP2P#db9e70d2 = InputPrivacyKey;
inputPrivacyKeyForwards#a4dd4c08 = InputPrivacyKey;
inputPrivacyKeyProfilePhoto#5719bacc = InputPrivacyKey;
inputPrivacyKeyPhoneNumber#352dafa = InputPrivacyKey;
inputPrivacyKeyAddedByPhone#d1219bdd = InputPrivacyKey;
inputPrivacyKeyVoiceMessages#aee69d68 = InputPrivacyKey;
inputPrivacyKeyAbout#3823cc40 = InputPrivacyKey;
inputPrivacyKeyBirthday#d65a11cc = InputPrivacyKey;
inputPrivacyKeyStarGiftsAutoSave#e1732341 = InputPrivacyKey;
inputPrivacyKeyNoPaidMessages#bdc597b4 = InputPrivacyKey;
inputPrivacyKeySavedMusic#4dbe9226 = InputPrivacyKey;
```

## Used by

### Accepted by 2

[`account.getPrivacy`](../../method/account.getPrivacy/README.md) , [`account.setPrivacy`](../../method/account.setPrivacy/README.md)

## Layer history

* [Layer 19](../../layer/19/README.md) : Added
