[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / userProfilePhoto

# userProfilePhoto

User profile photo

```tl
userProfilePhoto#82d1f706 flags:# has_video:flags.0?true personal:flags.2?true photo_id:long stripped_thumb:flags.1?bytes dc_id:int = UserProfilePhoto;
```

* ID : `#82d1f706`
* Schema : API , Layer 233
* Added : [Layer 1](../../layer/1/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/userProfilePhoto/](https://tl.liveproto.dev/constructor/userProfilePhoto/)
* Telegram docs : [core.telegram.org/constructor/userProfilePhoto](https://core.telegram.org/constructor/userProfilePhoto)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `has_video` | `true` | Flag `flags.0` | Whether an animated profile picture is available for this user |
| `personal` | `true` | Flag `flags.2` | Whether this profile photo is only visible to us (i.e. it was set using [photos.uploadContactProfilePhoto](../../method/photos.uploadContactProfilePhoto/README.md)) |
| `photo_id` | `long` | Required | Identifier of the respective photo |
| `stripped_thumb` | `bytes` | Optional `flags.1` | Stripped thumbnail |
| `dc_id` | `int` | Required | DC ID where the photo is stored |

## Type

[`UserProfilePhoto`](../../type/UserProfilePhoto/README.md)

Other constructors of this type : [`userProfilePhotoEmpty`](../../constructor/userProfilePhotoEmpty/README.md)

## Related

[`userProfilePhotoEmpty`](../../constructor/userProfilePhotoEmpty/README.md) , [`privacyKeyProfilePhoto`](../../constructor/privacyKeyProfilePhoto/README.md) , [`inlineButtonTypeUserProfile`](../../constructor/inlineButtonTypeUserProfile/README.md) , [`inputPrivacyKeyProfilePhoto`](../../constructor/inputPrivacyKeyProfilePhoto/README.md) , [`messageActionSuggestProfilePhoto`](../../constructor/messageActionSuggestProfilePhoto/README.md) , [`inputInlineButtonTypeUserProfile`](../../constructor/inputInlineButtonTypeUserProfile/README.md) , [`photo`](../../constructor/photo/README.md) , [`user`](../../constructor/user/README.md)

## Layer history

* [Layer 151](../../layer/151/README.md) : Changed
* [Layer 128](../../layer/128/README.md) : Changed
* [Layer 127](../../layer/127/README.md) : Changed
* [Layer 116](../../layer/116/README.md) : Changed
* [Layer 98](../../layer/98/README.md) : Changed
* [Layer 2](../../layer/2/README.md) : Changed
* [Layer 1](../../layer/1/README.md) : Added
