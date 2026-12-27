[Overview](../../README.md) / [Methods](../../methods.md) / [users](../../methods.md#users) / getSavedMusic

# users.getSavedMusic

Get songs pinned to the user's profile, see here for more info

```tl
users.getSavedMusic#788d7fe3 id:InputUser offset:int limit:int hash:long = users.SavedMusic;
```

* ID : `#788d7fe3`
* Schema : API , Layer 233
* Added : [Layer 213](../../layer/213/README.md)
* LiveProto TL : [tl.liveproto.dev/method/users.getSavedMusic/](https://tl.liveproto.dev/method/users.getSavedMusic/)
* Telegram docs : [core.telegram.org/method/users.getSavedMusic](https://core.telegram.org/method/users.getSavedMusic)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | [`InputUser`](../../type/InputUser/README.md) | Required | The ID of the user |
| `offset` | `int` | Required | Offset for pagination |
| `limit` | `int` | Required | Maximum number of results to return, see pagination |
| `hash` | `long` | Required | Hash of the IDs of previously added songs, to avoid returning any result if there was no change |

## Result

[`users.SavedMusic`](../../type/users.SavedMusic/README.md)

Constructors that can be returned : [`users.savedMusicNotModified`](../../constructor/users.savedMusicNotModified/README.md) , [`users.savedMusic`](../../constructor/users.savedMusic/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `USER_ID_INVALID` | The provided user ID is invalid |

## Related

[`users.getSavedMusicByID`](../../method/users.getSavedMusicByID/README.md)

## Layer history

* [Layer 213](../../layer/213/README.md) : Added
