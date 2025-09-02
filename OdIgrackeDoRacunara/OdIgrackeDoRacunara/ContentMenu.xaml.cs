using System;
using System.Collections.Generic;
using System.Linq;
using System.Text;
using System.Windows;
using System.Windows.Controls;
using System.Windows.Data;
using System.Windows.Documents;
using System.Windows.Input;
using System.Windows.Media;
using System.Windows.Media.Imaging;
using System.Windows.Navigation;
using System.Windows.Shapes;

namespace OdIgrackeDoRacunara
{
    /// <summary>
    /// Interaction logic for ContentElementiKalkulatora.xaml
    /// </summary>
    public partial class ContentElementiKalkulatora : Page
    {
        public ContentElementiKalkulatora()
        {
            InitializeComponent();
        }

        private void ButtonBack_Click(object sender, RoutedEventArgs e)
        {
            MainWindow wnd = (MainWindow)Window.GetWindow(this);
            wnd.Close();
        }

        private void ButtonInfo_Click(object sender, RoutedEventArgs e)
        {
            HelpMenuContent wnd = new HelpMenuContent();
            wnd.ShowDialog();
        }
    }
}
