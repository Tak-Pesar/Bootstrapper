[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / ExportedChatlistInvite

# ExportedChatlistInvite

An exported chat folder deep link

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/ExportedChatlistInvite/](https://tl.liveproto.dev/type/ExportedChatlistInvite/)
* Telegram docs : [core.telegram.org/type/ExportedChatlistInvite](https://core.telegram.org/type/ExportedChatlistInvite)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`exportedChatlistInvite`](../../constructor/exportedChatlistInvite/README.md) | `#0c5181ac` | Exported chat folder deep link |

## Signature

```tl
exportedChatlistInvite#c5181ac flags:# title:string url:string peers:Vector<Peer> = ExportedChatlistInvite;
```

## Used by

### Returned by 1

[`chatlists.editExportedInvite`](../../method/chatlists.editExportedInvite/README.md)

### Contained in 2

[`chatlists.exportedChatlistInvite`](../../constructor/chatlists.exportedChatlistInvite/README.md) , [`chatlists.exportedInvites`](../../constructor/chatlists.exportedInvites/README.md)

## Layer history

* [Layer 158](../../layer/158/README.md) : Added
