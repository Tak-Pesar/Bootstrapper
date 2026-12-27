[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / saveRingtone

# account.saveRingtone

Save or remove saved notification sound

```tl
account.saveRingtone#3dea5b03 id:InputDocument unsave:Bool = account.SavedRingtone;
```

* ID : `#3dea5b03`
* Schema : API , Layer 233
* Added : [Layer 140](../../layer/140/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.saveRingtone/](https://tl.liveproto.dev/method/account.saveRingtone/)
* Telegram docs : [core.telegram.org/method/account.saveRingtone](https://core.telegram.org/method/account.saveRingtone)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | [`InputDocument`](../../type/InputDocument/README.md) | Required | Notification sound uploaded using [account.uploadRingtone](../../method/account.uploadRingtone/README.md) |
| `unsave` | [`Bool`](../../type/Bool/README.md) | Required | Whether to add or delete the notification sound |

## Result

[`account.SavedRingtone`](../../type/account.SavedRingtone/README.md)

Constructors that can be returned : [`account.savedRingtone`](../../constructor/account.savedRingtone/README.md) , [`account.savedRingtoneConverted`](../../constructor/account.savedRingtoneConverted/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `RINGTONE_INVALID` | The specified ringtone is invalid |

## Related

[`account.uploadRingtone`](../../method/account.uploadRingtone/README.md) , [`account.getSavedRingtones`](../../method/account.getSavedRingtones/README.md)

## Layer history

* [Layer 140](../../layer/140/README.md) : Added
