[Overview](../../README.md) / [Types](../../types.md) / [account](../../types.md#account) / SavedMusicIds

# account.SavedMusicIds

List of IDs of songs (document.ids) currently pinned on our profile, see here for more info

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/account.SavedMusicIds/](https://tl.liveproto.dev/type/account.SavedMusicIds/)
* Telegram docs : [core.telegram.org/type/account.SavedMusicIds](https://core.telegram.org/type/account.SavedMusicIds)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`account.savedMusicIdsNotModified`](../../constructor/account.savedMusicIdsNotModified/README.md) | `#4fc81d6e` | The list of IDs of songs (document.ids) currently pinned on our profile hasn't changed |
| [`account.savedMusicIds`](../../constructor/account.savedMusicIds/README.md) | `#998d6636` | List of IDs of songs (document.ids) currently pinned on our profile, see here for more info |

## Signature

```tl
account.savedMusicIdsNotModified#4fc81d6e = account.SavedMusicIds;
account.savedMusicIds#998d6636 ids:Vector<long> = account.SavedMusicIds;
```

## Used by

### Returned by 1

[`account.getSavedMusicIds`](../../method/account.getSavedMusicIds/README.md)

## Layer history

* [Layer 213](../../layer/213/README.md) : Added
