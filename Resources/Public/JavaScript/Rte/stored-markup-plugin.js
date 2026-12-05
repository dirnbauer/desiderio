/**
 * What CKEditor stores, for the Desiderio RTE presets (and the lab's default
 * preset): a save must not change what the editor did not edit.
 *
 * ItalicAsEm: CKEditor's Italic plugin writes <i>, so every save turned the
 * <em> of stored text into <i>. This downcast converter, at high priority,
 * writes <em> instead. Reading stays with the Italic plugin, which takes <em>,
 * <i> and font-style: italic alike.
 *
 * NoListItemIds: the list plugin marks every list item with a
 * data-list-item-id in its view; the data output leaves it out only when the
 * caller passes skipListItemIds, which TYPO3 does not (it calls getData()
 * without options). The attribute is an editing aid with no meaning in stored
 * HTML, so every getData() of the editor asks for the output without it.
 */
import { Plugin } from '@ckeditor/ckeditor5-core';

export class ItalicAsEm extends Plugin {
  static get pluginName() {
    return 'ItalicAsEm';
  }

  init() {
    this.editor.conversion.for('downcast').attributeToElement({
      model: 'italic',
      view: 'em',
      converterPriority: 'high',
    });
  }
}

export class NoListItemIds extends Plugin {
  static get pluginName() {
    return 'NoListItemIds';
  }

  init() {
    // DataController#get is a decorated method: a high-priority listener sees
    // its options before the list plugin's downcast does.
    this.editor.data.on('get', (event, args) => {
      args[0] = { ...(args[0] ?? {}), skipListItemIds: true };
    }, { priority: 'high' });
  }
}
