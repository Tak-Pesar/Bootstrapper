[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / saveMusic

# account.saveMusic

Adds or removes a song from the current user's profile see here for more info on the music tab of the profile page

```tl
account.saveMusic#b26732a9 flags:# unsave:flags.0?true id:InputDocument after_id:flags.1?InputDocument = Bool;
```

* ID : `#b26732a9`
* Schema : API , Layer 233
* Added : [Layer 213](../../layer/213/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.saveMusic/](https://tl.liveproto.dev/method/account.saveMusic/)
* Telegram docs : [core.telegram.org/method/account.saveMusic](https://core.telegram.org/method/account.saveMusic)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `unsave` | `true` | Flag `flags.0` | If set, removes the song |
| `id` | [`InputDocument`](../../type/InputDocument/README.md) | Required | The song to add or remove; can be an already added song when reordering songs with after\_id. Adding an already added song will never re-add it, only move it to the top of the song list (or after the song passed in after\_id) |
| `after_id` | [`InputDocument`](../../type/InputDocument/README.md) | Optional `flags.1` | If set, the song will be added after the passed song (must be already pinned on the profile) |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `DOCUMENT_INVALID` | The specified document is invalid |

## Related

[`account.getSavedMusicIds`](../../method/account.getSavedMusicIds/README.md)

## Layer history

* [Layer 213](../../layer/213/README.md) : Added
