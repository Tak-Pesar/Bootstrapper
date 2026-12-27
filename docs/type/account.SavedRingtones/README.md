[Overview](../../README.md) / [Types](../../types.md) / [account](../../types.md#account) / SavedRingtones

# account.SavedRingtones

Contains a list of saved notification sounds

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/account.SavedRingtones/](https://tl.liveproto.dev/type/account.SavedRingtones/)
* Telegram docs : [core.telegram.org/type/account.SavedRingtones](https://core.telegram.org/type/account.SavedRingtones)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`account.savedRingtonesNotModified`](../../constructor/account.savedRingtonesNotModified/README.md) | `#fbf6e8b1` | The notification sound list hasn't changed |
| [`account.savedRingtones`](../../constructor/account.savedRingtones/README.md) | `#c1e92cc5` | A list of saved notification sounds |

## Signature

```tl
account.savedRingtonesNotModified#fbf6e8b1 = account.SavedRingtones;
account.savedRingtones#c1e92cc5 hash:long ringtones:Vector<Document> = account.SavedRingtones;
```

## Used by

### Returned by 1

[`account.getSavedRingtones`](../../method/account.getSavedRingtones/README.md)

## Layer history

* [Layer 140](../../layer/140/README.md) : Added
