[Overview](../../README.md) / [Types](../../types.md) / [users](../../types.md#users) / SavedMusic

# users.SavedMusic

List of songs (document.ids) currently pinned on a user's profile, see here for more info

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/users.SavedMusic/](https://tl.liveproto.dev/type/users.SavedMusic/)
* Telegram docs : [core.telegram.org/type/users.SavedMusic](https://core.telegram.org/type/users.SavedMusic)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`users.savedMusicNotModified`](../../constructor/users.savedMusicNotModified/README.md) | `#e3878aa4` | This subset of the songs currently pinned on a user's profile hasn't changed, see here for more info |
| [`users.savedMusic`](../../constructor/users.savedMusic/README.md) | `#34a2f297` | List of songs currently pinned on a user's profile, see here for more info |

## Signature

```tl
users.savedMusicNotModified#e3878aa4 count:int = users.SavedMusic;
users.savedMusic#34a2f297 count:int documents:Vector<Document> = users.SavedMusic;
```

## Used by

### Returned by 2

[`users.getSavedMusic`](../../method/users.getSavedMusic/README.md) , [`users.getSavedMusicByID`](../../method/users.getSavedMusicByID/README.md)

## Layer history

* [Layer 213](../../layer/213/README.md) : Added
