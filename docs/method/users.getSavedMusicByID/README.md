[Overview](../../README.md) / [Methods](../../methods.md) / [users](../../methods.md#users) / getSavedMusicByID

# users.getSavedMusicByID

Check if the passed songs are still pinned to the user's profile, or refresh the file references of songs pinned on a user's profile see here for more info

```tl
users.getSavedMusicByID#7573a4e9 id:InputUser documents:Vector<InputDocument> = users.SavedMusic;
```

* ID : `#7573a4e9`
* Schema : API , Layer 233
* Added : [Layer 213](../../layer/213/README.md)
* LiveProto TL : [tl.liveproto.dev/method/users.getSavedMusicByID/](https://tl.liveproto.dev/method/users.getSavedMusicByID/)
* Telegram docs : [core.telegram.org/method/users.getSavedMusicByID](https://core.telegram.org/method/users.getSavedMusicByID)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | [`InputUser`](../../type/InputUser/README.md) | Required | The ID of the user |
| `documents` | `Vector<`[`InputDocument`](../../type/InputDocument/README.md)`>` | Required | The songs (here, file\_reference can be empty to refresh file references) |

## Result

[`users.SavedMusic`](../../type/users.SavedMusic/README.md)

Constructors that can be returned : [`users.savedMusicNotModified`](../../constructor/users.savedMusicNotModified/README.md) , [`users.savedMusic`](../../constructor/users.savedMusic/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `USER_ID_INVALID` | The provided user ID is invalid |

## Related

[`users.getSavedMusic`](../../method/users.getSavedMusic/README.md)

## Layer history

* [Layer 213](../../layer/213/README.md) : Added
