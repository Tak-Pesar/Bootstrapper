[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / DialogFilter

# DialogFilter

Dialog filter (folder )

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/DialogFilter/](https://tl.liveproto.dev/type/DialogFilter/)
* Telegram docs : [core.telegram.org/type/DialogFilter](https://core.telegram.org/type/DialogFilter)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`dialogFilter`](../../constructor/dialogFilter/README.md) | `#aa472651` | Dialog filter AKA folder |
| [`dialogFilterDefault`](../../constructor/dialogFilterDefault/README.md) | `#363293ae` | Used only when reordering folders to indicate the default (all chats) folder |
| [`dialogFilterChatlist`](../../constructor/dialogFilterChatlist/README.md) | `#96537bd7` | A folder imported using a chat folder deep link |

## Signature

```tl
dialogFilter#aa472651 flags:# contacts:flags.0?true non_contacts:flags.1?true groups:flags.2?true broadcasts:flags.3?true bots:flags.4?true exclude_muted:flags.11?true exclude_read:flags.12?true exclude_archived:flags.13?true title_noanimate:flags.28?true id:int title:TextWithEntities emoticon:flags.25?string color:flags.27?int pinned_peers:Vector<InputPeer> include_peers:Vector<InputPeer> exclude_peers:Vector<InputPeer> = DialogFilter;
dialogFilterDefault#363293ae = DialogFilter;
dialogFilterChatlist#96537bd7 flags:# has_my_invites:flags.26?true title_noanimate:flags.28?true id:int title:TextWithEntities emoticon:flags.25?string color:flags.27?int pinned_peers:Vector<InputPeer> include_peers:Vector<InputPeer> = DialogFilter;
```

## Used by

### Accepted by 1

[`messages.updateDialogFilter`](../../method/messages.updateDialogFilter/README.md)

### Contained in 4

[`chatlists.exportedChatlistInvite`](../../constructor/chatlists.exportedChatlistInvite/README.md) , [`dialogFilterSuggested`](../../constructor/dialogFilterSuggested/README.md) , [`messages.dialogFilters`](../../constructor/messages.dialogFilters/README.md) , [`updateDialogFilter`](../../constructor/updateDialogFilter/README.md)

## Layer history

* [Layer 111](../../layer/111/README.md) : Added
