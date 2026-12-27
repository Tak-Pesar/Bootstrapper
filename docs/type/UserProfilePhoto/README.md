[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / UserProfilePhoto

# UserProfilePhoto

Object contains info on the user's profile photo

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/UserProfilePhoto/](https://tl.liveproto.dev/type/UserProfilePhoto/)
* Telegram docs : [core.telegram.org/type/UserProfilePhoto](https://core.telegram.org/type/UserProfilePhoto)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`userProfilePhotoEmpty`](../../constructor/userProfilePhotoEmpty/README.md) | `#4f11bae1` | Profile photo has not been set, or was hidden |
| [`userProfilePhoto`](../../constructor/userProfilePhoto/README.md) | `#82d1f706` | User profile photo |

## Signature

```tl
userProfilePhotoEmpty#4f11bae1 = UserProfilePhoto;
userProfilePhoto#82d1f706 flags:# has_video:flags.0?true personal:flags.2?true photo_id:long stripped_thumb:flags.1?bytes dc_id:int = UserProfilePhoto;
```

## Used by

### Contained in 1

[`user`](../../constructor/user/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
