[Overview](../../README.md) / [Constructors](../../constructors.md) / [account](../../constructors.md#account) / savedRingtones

# account.savedRingtones

A list of saved notification sounds

```tl
account.savedRingtones#c1e92cc5 hash:long ringtones:Vector<Document> = account.SavedRingtones;
```

* ID : `#c1e92cc5`
* Schema : API , Layer 233
* Added : [Layer 140](../../layer/140/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/account.savedRingtones/](https://tl.liveproto.dev/constructor/account.savedRingtones/)
* Telegram docs : [core.telegram.org/constructor/account.savedRingtones](https://core.telegram.org/constructor/account.savedRingtones)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `long` | Required | Hash used for caching, for more info click here |
| `ringtones` | `Vector<`[`Document`](../../type/Document/README.md)`>` | Required | Saved notification sounds |

## Type

[`account.SavedRingtones`](../../type/account.SavedRingtones/README.md)

Other constructors of this type : [`account.savedRingtonesNotModified`](../../constructor/account.savedRingtonesNotModified/README.md)

## Related

[`account.savedRingtone`](../../constructor/account.savedRingtone/README.md) , [`account.savedRingtoneConverted`](../../constructor/account.savedRingtoneConverted/README.md) , [`account.savedRingtonesNotModified`](../../constructor/account.savedRingtonesNotModified/README.md) , [`account.savedMusicIds`](../../constructor/account.savedMusicIds/README.md) , [`account.savedMusicIdsNotModified`](../../constructor/account.savedMusicIdsNotModified/README.md)

## Layer history

* [Layer 140](../../layer/140/README.md) : Added
