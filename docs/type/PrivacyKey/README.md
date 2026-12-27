[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / PrivacyKey

# PrivacyKey

Privacy keys together with privacy rules indicate what can or can't someone do and are specified by a PrivacyKey constructor, and its input counterpart [InputPrivacyKey](../../type/InputPrivacyKey/README.md)

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/PrivacyKey/](https://tl.liveproto.dev/type/PrivacyKey/)
* Telegram docs : [core.telegram.org/type/PrivacyKey](https://core.telegram.org/type/PrivacyKey)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`privacyKeyStatusTimestamp`](../../constructor/privacyKeyStatusTimestamp/README.md) | `#bc2eab30` | Whether we can see the last online timestamp of this user |
| [`privacyKeyChatInvite`](../../constructor/privacyKeyChatInvite/README.md) | `#500e6dfa` | Whether the user can be invited to chats |
| [`privacyKeyPhoneCall`](../../constructor/privacyKeyPhoneCall/README.md) | `#3d662b7b` | Whether the user accepts phone calls |
| [`privacyKeyPhoneP2P`](../../constructor/privacyKeyPhoneP2P/README.md) | `#39491cc8` | Whether P2P connections in phone calls with this user are allowed |
| [`privacyKeyForwards`](../../constructor/privacyKeyForwards/README.md) | `#69ec56a3` | Whether messages forwarded from the user will be anonymously forwarded |
| [`privacyKeyProfilePhoto`](../../constructor/privacyKeyProfilePhoto/README.md) | `#96151fed` | Whether the profile picture of the user is visible |
| [`privacyKeyPhoneNumber`](../../constructor/privacyKeyPhoneNumber/README.md) | `#d19ae46d` | Whether the user allows us to see his phone number |
| [`privacyKeyAddedByPhone`](../../constructor/privacyKeyAddedByPhone/README.md) | `#42ffd42b` | Whether this user can be added to our contact list by their phone number |
| [`privacyKeyVoiceMessages`](../../constructor/privacyKeyVoiceMessages/README.md) | `#0697f414` | Whether the user accepts voice messages |
| [`privacyKeyAbout`](../../constructor/privacyKeyAbout/README.md) | `#a486b761` | Whether people can see your bio |
| [`privacyKeyBirthday`](../../constructor/privacyKeyBirthday/README.md) | `#2000a518` | Whether the user can see our birthday |
| [`privacyKeyStarGiftsAutoSave`](../../constructor/privacyKeyStarGiftsAutoSave/README.md) | `#2ca4fdf8` | Whether received gifts will be automatically displayed on our profile |
| [`privacyKeyNoPaidMessages`](../../constructor/privacyKeyNoPaidMessages/README.md) | `#17d348d2` | Who can send you messages without paying, if paid messages are enabled |
| [`privacyKeySavedMusic`](../../constructor/privacyKeySavedMusic/README.md) | `#ff7a571b` | Whether the user can see the songs we pinned to our profile |

## Signature

```tl
privacyKeyStatusTimestamp#bc2eab30 = PrivacyKey;
privacyKeyChatInvite#500e6dfa = PrivacyKey;
privacyKeyPhoneCall#3d662b7b = PrivacyKey;
privacyKeyPhoneP2P#39491cc8 = PrivacyKey;
privacyKeyForwards#69ec56a3 = PrivacyKey;
privacyKeyProfilePhoto#96151fed = PrivacyKey;
privacyKeyPhoneNumber#d19ae46d = PrivacyKey;
privacyKeyAddedByPhone#42ffd42b = PrivacyKey;
privacyKeyVoiceMessages#697f414 = PrivacyKey;
privacyKeyAbout#a486b761 = PrivacyKey;
privacyKeyBirthday#2000a518 = PrivacyKey;
privacyKeyStarGiftsAutoSave#2ca4fdf8 = PrivacyKey;
privacyKeyNoPaidMessages#17d348d2 = PrivacyKey;
privacyKeySavedMusic#ff7a571b = PrivacyKey;
```

## Used by

### Contained in 1

[`updatePrivacy`](../../constructor/updatePrivacy/README.md)

## Layer history

* [Layer 19](../../layer/19/README.md) : Added
