[Overview](../../README.md) / [Methods](../../methods.md) / [contacts](../../methods.md#contacts) / getLocated

# contacts.getLocated

Get users and geochats near you, see here for more info

```tl
contacts.getLocated#d348bc44 flags:# background:flags.1?true geo_point:InputGeoPoint self_expires:flags.0?int = Updates;
```

* ID : `#d348bc44`
* Schema : API , Layer 233
* Added : [Layer 102](../../layer/102/README.md)
* LiveProto TL : [tl.liveproto.dev/method/contacts.getLocated/](https://tl.liveproto.dev/method/contacts.getLocated/)
* Telegram docs : [core.telegram.org/method/contacts.getLocated](https://core.telegram.org/method/contacts.getLocated)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `background` | `true` | Flag `flags.1` | While the geolocation of the current user is public, clients should update it in the background every half-an-hour or so, while setting this flag. Do this only if the new location is more than 1 KM away from the previous one, or if the previous location is unknown |
| `geo_point` | [`InputGeoPoint`](../../type/InputGeoPoint/README.md) | Required | Geolocation |
| `self_expires` | `int` | Optional `flags.0` | If set, the geolocation of the current user will be public for the specified number of seconds; pass 0x7fffffff to disable expiry, 0 to make the current geolocation private; if the flag isn't set, no changes will be applied |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 406 | `BUSINESS_ADDRESS_ACTIVE` | The user is currently advertising a Business Location, the location may only be changed (or removed) using [account.updateBusinessLocation](../../method/account.updateBusinessLocation/README.md) . |
| 400 | `GEO_POINT_INVALID` | Invalid geoposition provided |
| 406 | `USERPIC_PRIVACY_REQUIRED` | You need to disable privacy settings for your profile picture in order to make your geolocation public |
| 406 | `USERPIC_UPLOAD_REQUIRED` | You must have a profile picture to publish your geolocation |

## Layer history

* [Layer 110](../../layer/110/README.md) : Changed
* [Layer 102](../../layer/102/README.md) : Added
