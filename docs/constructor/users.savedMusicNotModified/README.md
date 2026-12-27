[Overview](../../README.md) / [Constructors](../../constructors.md) / [users](../../constructors.md#users) / savedMusicNotModified

# users.savedMusicNotModified

This subset of the songs currently pinned on a user's profile hasn't changed, see here for more info

```tl
users.savedMusicNotModified#e3878aa4 count:int = users.SavedMusic;
```

* ID : `#e3878aa4`
* Schema : API , Layer 233
* Added : [Layer 213](../../layer/213/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/users.savedMusicNotModified/](https://tl.liveproto.dev/constructor/users.savedMusicNotModified/)
* Telegram docs : [core.telegram.org/constructor/users.savedMusicNotModified](https://core.telegram.org/constructor/users.savedMusicNotModified)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `count` | `int` | Required | Total number of songs on the user's profile |

## Type

[`users.SavedMusic`](../../type/users.SavedMusic/README.md)

Other constructors of this type : [`users.savedMusic`](../../constructor/users.savedMusic/README.md)

## Related

[`users.savedMusic`](../../constructor/users.savedMusic/README.md)

## Layer history

* [Layer 213](../../layer/213/README.md) : Added
