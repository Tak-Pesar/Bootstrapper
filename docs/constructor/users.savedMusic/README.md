[Overview](../../README.md) / [Constructors](../../constructors.md) / [users](../../constructors.md#users) / savedMusic

# users.savedMusic

List of songs currently pinned on a user's profile, see here for more info

```tl
users.savedMusic#34a2f297 count:int documents:Vector<Document> = users.SavedMusic;
```

* ID : `#34a2f297`
* Schema : API , Layer 233
* Added : [Layer 213](../../layer/213/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/users.savedMusic/](https://tl.liveproto.dev/constructor/users.savedMusic/)
* Telegram docs : [core.telegram.org/constructor/users.savedMusic](https://core.telegram.org/constructor/users.savedMusic)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `count` | `int` | Required | Total number of songs (can be bigger than documents depending on the passed limit, and the default maximum limit in which case pagination is required) |
| `documents` | `Vector<`[`Document`](../../type/Document/README.md)`>` | Required | Songs |

## Type

[`users.SavedMusic`](../../type/users.SavedMusic/README.md)

Other constructors of this type : [`users.savedMusicNotModified`](../../constructor/users.savedMusicNotModified/README.md)

## Related

[`users.savedMusicNotModified`](../../constructor/users.savedMusicNotModified/README.md)

## Layer history

* [Layer 213](../../layer/213/README.md) : Added
