[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / GlobalPrivacySettings

# GlobalPrivacySettings

Global privacy settings

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/GlobalPrivacySettings/](https://tl.liveproto.dev/type/GlobalPrivacySettings/)
* Telegram docs : [core.telegram.org/type/GlobalPrivacySettings](https://core.telegram.org/type/GlobalPrivacySettings)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`globalPrivacySettings`](../../constructor/globalPrivacySettings/README.md) | `#fe41b34f` | Global privacy settings |

## Signature

```tl
globalPrivacySettings#fe41b34f flags:# archive_and_mute_new_noncontact_peers:flags.0?true keep_archived_unmuted:flags.1?true keep_archived_folders:flags.2?true hide_read_marks:flags.3?true new_noncontact_peers_require_premium:flags.4?true display_gifts_button:flags.7?true noncontact_peers_paid_stars:flags.5?long disallowed_gifts:flags.6?DisallowedGiftsSettings = GlobalPrivacySettings;
```

## Used by

### Returned by 2

[`account.getGlobalPrivacySettings`](../../method/account.getGlobalPrivacySettings/README.md) , [`account.setGlobalPrivacySettings`](../../method/account.setGlobalPrivacySettings/README.md)

### Accepted by 1

[`account.setGlobalPrivacySettings`](../../method/account.setGlobalPrivacySettings/README.md)

## Layer history

* [Layer 116](../../layer/116/README.md) : Added
